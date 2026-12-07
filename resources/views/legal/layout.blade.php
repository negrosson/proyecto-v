<!DOCTYPE html>
<html lang="es-CL" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ $legal['brand'] }}</title>
    <meta name="description" content="@yield('description')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_CL">
    <meta property="og:site_name" content="{{ $legal['brand'] }}">
    <meta property="og:url" content="@yield('canonical')">
    <meta property="og:title" content="@yield('title') | {{ $legal['brand'] }}">
    <meta property="og:description" content="@yield('description')">

    <x-seo-json-ld
        :settings="$settings"
        page-type="legal"
        :categories="$categories"
        :breadcrumbs="[
            ['name' => 'Inicio', 'url' => route('catalog.index')],
            ['name' => trim($__env->yieldContent('breadcrumb')), 'url' => trim($__env->yieldContent('canonical'))],
        ]"
    />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
    <script defer src="{{ asset('vendor/alpinejs/alpine.min.js') }}"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{
        mobileMenuOpen: false,
        isDark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        }
      }"
      class="bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans antialiased min-h-screen flex flex-col selection:bg-amber-500 selection:text-white overflow-x-clip transition-colors duration-200">

    <!-- HEADER -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2 sm:gap-4 min-w-0">
            <a href="{{ route('catalog.index') }}" class="flex items-center shrink-0 group focus:outline-none">
                <x-brand-logo variant="header" :settings="$settings" />
            </a>

            <nav class="hidden lg:flex items-center gap-4 xl:gap-6 text-[11px] xl:text-xs uppercase tracking-wider font-semibold text-zinc-600 dark:text-zinc-400 whitespace-nowrap">
                <a href="{{ route('catalog.index') }}" class="hover:text-zinc-900 dark:hover:text-white transition-colors py-1">Inicio</a>
                <x-catalog-nav-dropdown :categories="$categories" :interactive="false" :adaptive="false" />
                <a href="{{ route('catalog.montajes') }}" class="hover:text-zinc-900 dark:hover:text-white transition-colors py-1">Montajes</a>
                <a href="{{ route('catalog.como-cotizar') }}" class="hover:text-zinc-900 dark:hover:text-white transition-colors py-1">Cómo Cotizar</a>
                <a href="{{ route('catalog.index') }}#contacto" class="hover:text-zinc-900 dark:hover:text-white transition-colors py-1">Contacto</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('catalog.index') }}#catalogo"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-zinc-900 hover:bg-zinc-800 dark:bg-amber-500 dark:hover:bg-amber-400 text-white dark:text-zinc-950 text-xs font-semibold transition shadow-sm">
                    <span>&larr; Volver al Catálogo</span>
                </a>
                <button @click="toggleTheme()"
                        type="button"
                        aria-label="Cambiar tema claro/oscuro"
                        class="w-9 h-9 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-amber-400 flex items-center justify-center border border-zinc-200 dark:border-zinc-700">
                    <svg x-show="isDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg x-show="!isDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        aria-label="Abrir menú"
                        class="lg:hidden p-2 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-200">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen"
             x-transition
             @click.outside="mobileMenuOpen = false"
             class="lg:hidden bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-800 px-5 py-4 space-y-2"
             style="display: none;">
            <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">Inicio</a>
            <x-catalog-mobile-categories :categories="$categories" :interactive="false" />
            <a href="{{ route('catalog.montajes') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">Montajes</a>
            <a href="{{ route('catalog.como-cotizar') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">Cómo Cotizar</a>
            <a href="{{ route('catalog.index') }}#contacto" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">Contacto</a>
        </div>
    </header>

    <!-- CONTENIDO LEGAL -->
    <main class="flex-1 py-10 sm:py-14">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Navegación rápida entre documentos legales -->
            <div class="flex flex-wrap items-center gap-2 mb-6">
                <a href="{{ route('legal.terms') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition border {{ request()->routeIs('legal.terms') ? 'bg-zinc-900 dark:bg-amber-500 text-white dark:text-zinc-950 border-zinc-900 dark:border-amber-500' : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border-zinc-200 dark:border-zinc-800 hover:border-amber-400' }}">
                    Términos y Condiciones
                </a>
                <a href="{{ route('legal.privacy') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition border {{ request()->routeIs('legal.privacy') ? 'bg-zinc-900 dark:bg-amber-500 text-white dark:text-zinc-950 border-zinc-900 dark:border-amber-500' : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border-zinc-200 dark:border-zinc-800 hover:border-amber-400' }}">
                    Política de Privacidad
                </a>
                <a href="{{ route('legal.cookies') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition border {{ request()->routeIs('legal.cookies') ? 'bg-zinc-900 dark:bg-amber-500 text-white dark:text-zinc-950 border-zinc-900 dark:border-amber-500' : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border-zinc-200 dark:border-zinc-800 hover:border-amber-400' }}">
                    Política de Cookies
                </a>
            </div>

            <article class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/90 dark:border-zinc-800 shadow-sm p-6 sm:p-10 space-y-8">
                <!-- Encabezado -->
                <header class="pb-6 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-[10px] font-mono uppercase tracking-[0.2em] text-amber-800 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 px-3 py-1 rounded-full inline-block mb-3 font-semibold">
                        Marco Legal &bull; Chile
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-medium text-zinc-900 dark:text-white tracking-tight">
                        @yield('heading')
                    </h1>
                    <p class="mt-2.5 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 font-light">
                        Última actualización: {{ now()->format('d/m/Y') }} &bull; Aplicable al sitio oficial <strong>arriendomobiliario.cl</strong>
                    </p>
                </header>

                <!-- Ficha del Titular -->
                <div class="rounded-2xl bg-zinc-50 dark:bg-zinc-950/70 border border-zinc-200/80 dark:border-zinc-800 p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="block text-[10px] font-mono uppercase tracking-wider text-zinc-400">Titular / Productora</span>
                        <span class="font-semibold text-zinc-900 dark:text-white">{{ $legal['brand'] }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-mono uppercase tracking-wider text-zinc-400">RUT</span>
                        <span class="font-mono font-semibold text-zinc-900 dark:text-white">{{ $legal['rut'] }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-mono uppercase tracking-wider text-zinc-400">Dirección Única (Bodega / Operaciones)</span>
                        <span class="text-zinc-700 dark:text-zinc-300">{{ $legal['address'] }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-mono uppercase tracking-wider text-zinc-400">Correo Oficial &amp; Horario</span>
                        <a href="mailto:{{ $legal['email'] }}" class="text-amber-700 dark:text-amber-400 hover:underline font-medium break-all">{{ $legal['email'] }}</a>
                        <span class="block text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $legal['hours'] }}</span>
                    </div>
                </div>

                <!-- Cuerpo del Documento -->
                <div class="space-y-6 text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed">
                    @yield('content')
                </div>
            </article>
        </div>
    </main>

    <!-- FOOTER LEGAL -->
    <footer class="bg-white dark:bg-zinc-950 border-t border-zinc-200 dark:border-zinc-800 py-8 text-xs text-zinc-500 dark:text-zinc-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="font-mono text-[11px] text-center sm:text-left">
                &copy; {{ date('Y') }} {{ $legal['brand'] }} &bull; RUT {{ $legal['rut'] }}. Todos los derechos reservados.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[11px] font-medium">
                <a href="{{ route('legal.terms') }}" class="hover:text-zinc-900 dark:hover:text-white transition">Términos y Condiciones</a>
                <a href="{{ route('legal.privacy') }}" class="hover:text-zinc-900 dark:hover:text-white transition">Política de Privacidad</a>
                <a href="{{ route('legal.cookies') }}" class="hover:text-zinc-900 dark:hover:text-white transition">Política de Cookies</a>
            </div>
        </div>
    </footer>
</body>
</html>
