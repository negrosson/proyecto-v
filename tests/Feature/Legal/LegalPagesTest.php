<?php

declare(strict_types=1);

namespace Tests\Feature\Legal;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_legal_pages_render_with_real_business_details_and_seo_metadata(): void
    {
        foreach ([
            route('legal.terms') => 'Términos y Condiciones de Uso y Arriendo',
            route('legal.privacy') => 'Política de Privacidad y Protección de Datos Personales',
            route('legal.cookies') => 'Política de Cookies y Almacenamiento Local',
        ] as $url => $heading) {
            $response = $this->get($url);

            $response->assertOk();
            $response->assertSee($heading);
            $response->assertSee('13.697.300-2');
            $response->assertSee('Central Nino García 3541');
            $response->assertSee('productoraeventosvys@gmail.com');
            $response->assertSee('Lunes a Viernes de 09:00 a 17:00 hrs.');
            $response->assertSee('<link rel="canonical" href="'.$url.'">', false);
            $response->assertSee('"@type":"BreadcrumbList"', false);
        }
    }

    public function test_all_public_footers_and_sitemap_include_legal_routes(): void
    {
        Cache::forget('seo.sitemap_xml');

        foreach ([
            route('catalog.index'),
            route('catalog.montajes'),
            route('catalog.como-cotizar'),
        ] as $publicUrl) {
            $response = $this->get($publicUrl);

            $response->assertOk();
            $response->assertSee(route('legal.terms'), false);
            $response->assertSee(route('legal.privacy'), false);
            $response->assertSee(route('legal.cookies'), false);
        }

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertSee(route('legal.terms'), false);
        $sitemap->assertSee(route('legal.privacy'), false);
        $sitemap->assertSee(route('legal.cookies'), false);
    }
}
