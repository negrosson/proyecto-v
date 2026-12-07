@extends('legal.layout')

@section('title', 'Términos y Condiciones de Uso y Arriendo')
@section('breadcrumb', 'Términos y Condiciones')
@section('canonical', route('legal.terms'))
@section('description', 'Términos y condiciones de uso del sitio web y servicio de arriendo de mobiliario, vajilla, mantelería, carpas y servicios integrales para eventos en Santiago y regiones.')
@section('heading', 'Términos y Condiciones de Uso y Arriendo')

@section('content')
    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">1. Aceptación y alcance</h2>
        <p>
            El acceso, navegación y solicitud de cotizaciones a través de <strong>arriendomobiliario.cl</strong>, operado por <strong>{{ $legal['brand'] }}</strong> (RUT <strong>{{ $legal['rut'] }}</strong>), implica la aceptación íntegra de los presentes Términos y Condiciones, conforme a la legislación vigente de la República de Chile, en particular la Ley N° 19.496 sobre Protección de los Derechos de los Consumidores.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">2. Naturaleza referencial del cotizador web y precios</h2>
        <p>
            El catálogo en línea y la lista de cotización enviada por WhatsApp o formulario web constituyen una <strong>solicitud de cotización referencial</strong>. El envío de una cotización <strong>no reserva stock, no bloquea fechas ni perfecciona un contrato de arriendo</strong> hasta que nuestro equipo confirme formalmente la disponibilidad de los artículos, el valor del flete/montaje y se verifique el abono de reserva correspondiente.
        </p>
        <p>
            Todos los valores publicados están expresados en pesos chilenos (CLP) por unidad o set según se indique en cada ficha, corresponden al periodo estándar de arriendo por evento y pueden actualizarse sin previo aviso para futuras cotizaciones (respetando siempre las cotizaciones vigentes ya confirmadas). Las tarifas de transporte, despacho, retiro y montajes especiales se cotizan según comuna, distancia y volumen del pedido.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">3. Reservas, abonos, modificaciones y cancelaciones</h2>
        <ul class="list-disc pl-5 space-y-1.5">
            <li>La reserva definitiva de mobiliario, vajilla, mantelería, carpas o servicios integrales se confirma únicamente mediante el abono acordado con nuestro equipo comercial, el cual además respalda la garantía del arriendo según las condiciones informadas al confirmar.</li>
            <li>Cualquier solicitud de ampliación de cantidades queda sujeta a disponibilidad de bodega en la fecha requerida.</li>
            <li>Las condiciones de reprogramación, disminución de ítems o cancelación de fecha reservada se informan de manera expresa en la confirmación de cada evento y se rigen por los plazos previos al despacho logístico.</li>
        </ul>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">4. Despacho, retiro y cobertura geográfica</h2>
        <p>
            Operamos desde nuestra dirección única en <strong>{{ $legal['address'] }}</strong>, con horario de atención administrativa y coordinación de <strong>{{ $legal['hours'] }}</strong>. Prestamos servicio de <strong>despacho y retiro coordinado en toda la Región Metropolitana y también en Regiones</strong>, previa factibilidad logística y cotización de flete.
        </p>
        <p>
            El cliente debe informar previamente cualquier restricción de acceso (horarios de condominio o centro de eventos, estacionamiento de camión, escaleras, pendientes o ascensores) y designar una persona responsable tanto en la recepción como en la devolución para efectuar el conteo conjunto de los artículos.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">5. Cuidado de especies, lavado incluido, garantía y mermas</h2>
        <ul class="list-disc pl-5 space-y-1.5">
            <li><strong>Lavado incluido:</strong> nuestro servicio incluye el lavado y sanitización profesional de la vajilla, cristalería y mantelería arrendada. Solo se solicita retirar restos sólidos de comida y devolver las piezas en sus cajas o contenedores originales.</li>
            <li><strong>Responsabilidad y mermas:</strong> desde la entrega hasta el retiro efectivo, el cliente es responsable de la integridad y custodia de todos los artículos recibidos. En caso de quiebres, pérdidas, extravíos, quemaduras, manchas irreversibles (cera, tintas, óxido o humedad prolongada) o daños estructurales, se descontará el valor de reposición o reparación correspondiente desde la garantía entregada.</li>
            <li><strong>Devolución de garantía:</strong> una vez retirado y verificado el inventario completo en bodega, el saldo restante de la garantía se devuelve mediante transferencia electrónica directa a la cuenta informada por el cliente.</li>
        </ul>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">6. Fotografías referenciales y Propiedad Intelectual (Ley N° 17.336)</h2>
        <p>
            Las fotografías del catálogo son referenciales y buscan representar fielmente cada pieza; pueden existir leves variaciones de tonalidad por iluminación o partida de fabricación.
        </p>
        <p>
            Todos los derechos sobre la marca <strong>{{ $legal['brand'] }}</strong>, logotipos, diseño gráfico, textos, estructura del catálogo y <strong>especialmente las fotografías reales de nuestros montajes y artículos</strong> pertenecen exclusivamente a su titular y están protegidos por la Ley N° 17.336 sobre Propiedad Intelectual. Queda estrictamente prohibida su reproducción, descarga masiva, distribución o uso comercial por terceros o competidores sin autorización previa por escrito.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">7. Uso prohibido del sitio y seguridad informática</h2>
        <p>
            Para proteger la disponibilidad e integridad de esta plataforma, queda prohibido realizar extracción automatizada de datos o precios (<em>scraping</em>), uso de bots, envío de spam mediante los formularios de contacto o cotización, pruebas de intrusión no autorizadas, suplantación de identidad o cualquier acción destinada a sobrecargar o vulnerar los sistemas del sitio. Nos reservamos el derecho de bloquear accesos abusivos y ejercer las acciones legales correspondientes conforme a la Ley N° 21.459 sobre Delitos Informáticos.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">8. Legislación aplicable y contacto</h2>
        <p>
            Estos Términos y Condiciones se rigen por las leyes de la República de Chile. Ante cualquier consulta, reclamo o solicitud relacionada con tu arriendo o el uso de este sitio, puedes escribirnos directamente a <a href="mailto:{{ $legal['email'] }}" class="text-amber-700 dark:text-amber-400 font-semibold hover:underline">{{ $legal['email'] }}</a> dentro de nuestro horario de atención ({{ $legal['hours'] }}).
        </p>
    </section>
@endsection
