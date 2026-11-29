@props([
    'settings' => null,
    'pageType' => 'home',
    'faqs' => null,
    'categories' => null,
    'activeCategory' => null,
    'products' => null,
    'breadcrumbs' => [],
])

@php
    $siteUrl = rtrim((string) config('app.url', url('/')), '/');
    $siteName = $settings?->site_name ?? 'VYS · Productora de Eventos';
    $siteDescription = $settings?->hero_subtitle ?? 'Arriendo de mobiliario de etiqueta, vajilla fina, cristalería y mantelería para bodas, galas y eventos corporativos en Santiago y regiones.';
    $logoUrl = ! empty($settings?->logo_path)
        ? asset('storage/'.$settings->logo_path)
        : asset('images/brand/logo-vys.svg');

    $sameAs = array_values($settings?->socialLinks() ?? []);

    $localBusiness = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => $siteUrl.'/#business',
        'name' => $siteName,
        'description' => $siteDescription,
        'url' => $siteUrl,
        'logo' => $logoUrl,
        'image' => ! empty($settings?->hero_bg_image)
            ? asset('storage/'.$settings->hero_bg_image)
            : asset('images/montajes/teno-mesa-principal.jpg'),
        'telephone' => $settings?->cleanTelPhone() ?? '+56229876543',
        'email' => $settings?->company_email ?? 'contacto@arriendomobiliario.cl',
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $settings?->company_address ?? 'Santiago, Región Metropolitana',
            'addressLocality' => 'Santiago',
            'addressRegion' => 'Región Metropolitana',
            'addressCountry' => 'CL',
        ],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Santiago'],
            ['@type' => 'City', 'name' => 'Las Condes'],
            ['@type' => 'City', 'name' => 'Providencia'],
            ['@type' => 'City', 'name' => 'Vitacura'],
            ['@type' => 'City', 'name' => 'Lo Barnechea'],
            ['@type' => 'City', 'name' => 'Ñuñoa'],
            ['@type' => 'City', 'name' => 'Huechuraba'],
            ['@type' => 'City', 'name' => 'Colina'],
            ['@type' => 'AdministrativeArea', 'name' => 'Región Metropolitana de Santiago'],
            ['@type' => 'Country', 'name' => 'Chile'],
        ],
    ];

    if ($sameAs !== []) {
        $localBusiness['sameAs'] = $sameAs;
    }

    if ($categories !== null && count($categories) > 0) {
        $localBusiness['hasOfferCatalog'] = [
            '@type' => 'OfferCatalog',
            'name' => 'Catálogo de Arriendo de Mobiliario, Vajilla y Menaje para Eventos',
            'itemListElement' => collect($categories)->map(static fn ($cat): array => [
                '@type' => 'OfferCatalog',
                'name' => 'Arriendo de '.(string) $cat->name,
                'url' => route('catalog.category', $cat->slug),
            ])->values()->all(),
        ];
    }

    $schemas = [$localBusiness];

    if ($pageType === 'home') {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl.'/#website',
            'url' => $siteUrl,
            'name' => $siteName,
            'inLanguage' => 'es-CL',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $siteUrl.'/?buscar={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    // ItemList de productos visibles con precios en CLP y disponibilidad para resultados enriquecidos
    if ($products !== null) {
        $productItems = collect(method_exists($products, 'items') ? $products->items() : $products)
            ->take(12)
            ->values();

        if ($productItems->isNotEmpty()) {
            $listUrl = $activeCategory
                ? route('catalog.category', $activeCategory->slug)
                : route('catalog.index');

            $priceValidUntil = now()->endOfYear()->toDateString();

            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => $activeCategory
                    ? "Arriendo de {$activeCategory->name} para Eventos en Santiago"
                    : 'Catálogo de Arriendo de Mobiliario y Vajilla para Eventos',
                'url' => $listUrl,
                'numberOfItems' => $productItems->count(),
                'itemListElement' => $productItems->map(static function ($product, int $index) use ($activeCategory, $siteName, $listUrl, $priceValidUntil): array {
                    $categoryName = (string) ($product->category?->name ?? ($activeCategory?->name ?? 'Eventos'));
                    $rawDescription = trim(strip_tags((string) ($product->description ?? '')));
                    $productDescription = $rawDescription !== ''
                        ? $rawDescription
                        : "Arriendo de {$product->name} ({$categoryName}) para eventos, matrimonios y banquetes en Santiago y regiones con {$siteName}.";

                    return [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => [
                            '@type' => 'Product',
                            'name' => (string) $product->name,
                            'description' => $productDescription,
                            'sku' => (string) ($product->code ?? $product->id),
                            'image' => (string) $product->display_image_url,
                            'category' => $categoryName,
                            'brand' => [
                                '@type' => 'Brand',
                                'name' => $siteName,
                            ],
                            'offers' => [
                                '@type' => 'Offer',
                                'url' => $listUrl.'#catalogo',
                                'priceCurrency' => 'CLP',
                                'price' => (int) ($product->rental_price ?? 0),
                                'priceValidUntil' => $priceValidUntil,
                                'availability' => ((int) ($product->stock ?? 0)) > 0
                                    ? 'https://schema.org/InStock'
                                    : 'https://schema.org/OutOfStock',
                                'itemCondition' => 'https://schema.org/UsedCondition',
                                'shippingDetails' => [
                                    '@type' => 'OfferShippingDetails',
                                    'shippingRate' => [
                                        '@type' => 'MonetaryAmount',
                                        'value' => 0,
                                        'currency' => 'CLP',
                                    ],
                                    'shippingDestination' => [
                                        '@type' => 'DefinedRegion',
                                        'addressCountry' => 'CL',
                                    ],
                                    'deliveryTime' => [
                                        '@type' => 'ShippingDeliveryTime',
                                        'handlingTime' => [
                                            '@type' => 'QuantitativeValue',
                                            'minValue' => 0,
                                            'maxValue' => 1,
                                            'unitCode' => 'DAY',
                                        ],
                                        'transitTime' => [
                                            '@type' => 'QuantitativeValue',
                                            'minValue' => 0,
                                            'maxValue' => 1,
                                            'unitCode' => 'DAY',
                                        ],
                                    ],
                                ],
                                'hasMerchantReturnPolicy' => [
                                    '@type' => 'MerchantReturnPolicy',
                                    'applicableCountry' => 'CL',
                                    'returnPolicyCategory' => 'https://schema.org/MerchantReturnNotPermitted',
                                ],
                            ],
                        ],
                    ];
                })->all(),
            ];
        }
    }

    if ($faqs !== null && count($faqs) > 0) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(static fn ($faq): array => [
                '@type' => 'Question',
                'name' => (string) $faq->question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => (string) $faq->answer,
                ],
            ])->values()->all(),
        ];
    }

    if (is_array($breadcrumbs) && count($breadcrumbs) > 0) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($breadcrumbs)->values()->map(static fn (array $crumb, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => (string) $crumb['name'],
                'item' => (string) $crumb['url'],
            ])->all(),
        ];
    }
@endphp

@foreach ($schemas as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endforeach
