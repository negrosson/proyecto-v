@extends('legal.layout')

@section('title', 'Política de Privacidad y Protección de Datos Personales')
@section('breadcrumb', 'Política de Privacidad')
@section('canonical', route('legal.privacy'))
@section('description', 'Política de privacidad y tratamiento de datos personales de VYS Productora de Eventos conforme a la Ley 19.628 y Ley 21.719 de Chile.')
@section('heading', 'Política de Privacidad y Protección de Datos Personales')

@section('content')
    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">1. Responsable del tratamiento</h2>
        <p>
            <strong>{{ $legal['brand'] }}</strong>, RUT <strong>{{ $legal['rut'] }}</strong>, con domicilio operativo único en <strong>{{ $legal['address'] }}</strong>, es responsable del tratamiento de los datos personales que los usuarios proporcionan voluntariamente a través de <strong>arriendomobiliario.cl</strong>, en cumplimiento de la Ley N° 19.628 sobre Protección de la Vida Privada y las disposiciones de la Ley N° 21.719 de Protección de Datos Personales de Chile.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">2. Qué datos personales recopilamos</h2>
        <p>Recopilamos únicamente los datos mínimos necesarios que tú mismo ingresas al utilizar nuestros canales de atención:</p>
        <ul class="list-disc pl-5 space-y-1.5">
            <li><strong>Formulario de contacto:</strong> nombre completo, correo electrónico, teléfono (opcional), fecha del evento, dirección o comuna del evento y detalle de la consulta.</li>
            <li><strong>Cotizador en línea (WhatsApp):</strong> nombre, fecha estimada del evento (opcional), comuna o lugar y listado de artículos cotizados.</li>
            <li><strong>Cartera de clientes y facturación:</strong> si confirmas un arriendo o solicitas respaldo como cliente frecuente, podremos registrar teléfono, correo, comuna, RUT y datos necesarios para emitir boleta o factura electrónica y coordinar devoluciones de garantía.</li>
            <li><strong>Registros técnicos de seguridad:</strong> dirección IP y marcas de tiempo técnicas usadas estrictamente para prevenir spam, bots y accesos maliciosos.</li>
        </ul>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">3. Finalidad del uso de tus datos</h2>
        <p>Tus datos se utilizan exclusivamente para:</p>
        <ul class="list-disc pl-5 space-y-1.5">
            <li>Responder consultas y preparar cotizaciones personalizadas de arriendo de mobiliario, vajilla, mantelería, carpas o catering.</li>
            <li>Coordinar la logística de despacho, montaje y retiro en la Región Metropolitana y Regiones.</li>
            <li>Emitir documentos tributarios, gestionar reservas/garantías y llevar historial de atención para clientes frecuentes.</li>
            <li>Proteger la seguridad del sitio web y prevenir usos fraudulentos o automatizados.</li>
        </ul>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">4. No venta de datos y servicios de terceros</h2>
        <p>
            <strong>No vendemos, arrendamos ni cedemos tus datos personales a terceros con fines publicitarios o comerciales.</strong> Cuando decides iniciar una conversación mediante el botón de <strong>WhatsApp</strong>, la mensajería se realiza a través de la plataforma WhatsApp (Meta Platforms), sujeta a sus propios términos y políticas de privacidad.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">5. Seguridad y plazo de conservación</h2>
        <p>
            Aplicamos medidas técnicas y administrativas acordes al estándar actual: transmisión cifrada HTTPS/TLS, control de acceso restringido con autenticación de dos factores (2FA) en el panel interno, respaldos periódicos privados y auditoría de seguridad. Conservamos los datos únicamente durante el tiempo necesario para gestionar tu cotización, prestar el servicio contratado y cumplir obligaciones legales o tributarias en Chile.
        </p>
    </section>

    <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-zinc-900 dark:text-white">6. Tus derechos sobre tus datos personales (ARCO+)</h2>
        <p>
            En cualquier momento puedes ejercer tus derechos de <strong>Acceso</strong> (saber qué datos tenemos), <strong>Rectificación</strong> (corregir datos inexactos), <strong>Supresión / Cancelación</strong> (solicitar la eliminación de tus registros cuando no exista obligación legal de conservarlos) y <strong>Oposición</strong>.
        </p>
        <p>
            Para ejercer estos derechos, envía un correo a <a href="mailto:{{ $legal['email'] }}" class="text-amber-700 dark:text-amber-400 font-semibold hover:underline">{{ $legal['email'] }}</a> indicando tu nombre completo y solicitud. Responderemos dentro de nuestro horario de atención ({{ $legal['hours'] }}) y en los plazos establecidos por la ley chilena.
        </p>
    </section>
@endsection
