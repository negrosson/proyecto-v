@extends('legal.layout')

@section('title', 'Política de Cookies y Almacenamiento Local')
@section('breadcrumb', 'Política de Cookies')
@section('canonical', route('legal.cookies'))
@section('description', 'Información transparente sobre el uso de cookies técnicas esenciales y almacenamiento local en arriendomobiliario.cl.')
@section('heading', 'Política de Cookies y Almacenamiento Local')

@section('content')
    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">1. Qué son las cookies y el almacenamiento local</h2>
        <p>
            Las cookies y el almacenamiento local del navegador (<code>localStorage</code>) son pequeños archivos o registros que el sitio web guarda en tu dispositivo para funcionar correctamente, recordar tu lista de artículos seleccionados y proteger los formularios contra ataques automatizados.
        </p>
    </section>

    <section class="space-y-3">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">2. Qué utilizamos en arriendomobiliario.cl</h2>
        <p>
            Este sitio utiliza <strong>exclusivamente tecnologías técnicas esenciales</strong> para su funcionamiento. <strong>No instalamos cookies publicitarias invasivas ni vendemos perfiles de navegación a terceros.</strong>
        </p>

        <div class="overflow-x-auto rounded-2xl border border-zinc-200 dark:border-zinc-800">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950 text-zinc-700 dark:text-zinc-300 uppercase font-mono text-[10px]">
                    <tr>
                        <th class="px-4 py-3">Elemento</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Finalidad</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold text-zinc-900 dark:text-white">Sesión y Token CSRF</td>
                        <td class="px-4 py-3">Cookie técnica esencial (HTTPOnly / Secure)</td>
                        <td class="px-4 py-3">Proteger los envíos de formularios contra falsificación de peticiones (CSRF) y mantener segura la sesión.</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold text-zinc-900 dark:text-white">Lista de Cotización</td>
                        <td class="px-4 py-3">Almacenamiento local (<code>localStorage</code>)</td>
                        <td class="px-4 py-3">Conservar los productos y cantidades que agregas a tu cotización mientras navegas entre categorías o páginas.</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold text-zinc-900 dark:text-white">Preferencia de Tema</td>
                        <td class="px-4 py-3">Almacenamiento local (<code>localStorage</code>)</td>
                        <td class="px-4 py-3">Recordar si prefieres navegar el catálogo en modo claro o modo oscuro.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">3. Cómo gestionar o borrar estos datos</h2>
        <p>
            Puedes eliminar las cookies y el almacenamiento local en cualquier momento desde la configuración de privacidad de tu navegador (Chrome, Safari, Edge o Firefox). Ten en cuenta que deshabilitar las cookies técnicas esenciales puede impedir el envío seguro de los formularios del sitio.
        </p>
        <p>
            Si tienes dudas sobre esta política, puedes escribirnos a <a href="mailto:{{ $legal['email'] }}" class="text-amber-700 dark:text-amber-400 font-semibold hover:underline">{{ $legal['email'] }}</a>.
        </p>
    </section>
@endsection
