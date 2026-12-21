@php
    $siteUrl = rtrim((string) config('app.url'), '/');
    $contact = $firm['contact'];
@endphp

@extends('layouts.firm', [
    'title' => 'Política de privacidad | Santamaría Velasco & Asociados',
    'description' => 'Cómo tratamos sus datos personales en svaconsultores.com y en las consultas por WhatsApp, y cómo ejercer sus derechos según la LOPDP del Ecuador.',
    'canonical' => $siteUrl.'/privacidad',
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')
        @include('firm.partials.page-hero', [
            'crumb' => 'Política de privacidad',
            'eyebrow' => 'Información legal',
            'h1' => 'Política de privacidad',
            'intro' => 'Qué datos personales tratamos cuando visita este sitio o nos escribe, para qué los usamos y cómo puede ejercer sus derechos según la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).',
        ])

        <article class="bg-white py-16 md:py-24">
            <div class="prosa mx-auto max-w-3xl px-6">
                <p class="text-sm">Vigente desde el <time datetime="{{ $firm['updated_at'] }}">{{ \App\Support\SpanishDate::long($firm['updated_at']) }}</time>.</p>

                <h2>1. Quién es el responsable</h2>
                <p>El responsable del tratamiento es <strong>Santamaría Velasco &amp; Asociados</strong>, firma de abogados con sede en {{ $contact['city'] }}@if (! empty($contact['street_address'])) ({{ $contact['street_address'] }})@endif. Para cualquier asunto sobre sus datos puede escribirnos por WhatsApp al <a href="{{ \App\Support\WhatsApp::link('mis datos personales') }}" target="_blank" rel="noopener">{{ $contact['whatsapp'] }}</a>@if (! empty($contact['email'])) o al correo <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>@endif.</p>

                <h2>2. Qué datos tratamos</h2>
                <ul>
                    <li><strong>Datos técnicos de navegación.</strong> Al visitar el sitio, su navegador envía datos como la dirección IP, la fecha y hora, la página solicitada y el tipo de navegador. Quedan en los registros técnicos del servidor y de nuestro proveedor de red.</li>
                    <li><strong>Datos que usted nos envía por WhatsApp.</strong> Su nombre, número de teléfono y lo que nos cuente sobre su consulta. Este sitio no tiene formularios: el contacto empieza cuando usted decide escribirnos.</li>
                    <li><strong>Datos de la calculadora laboral.</strong> Las fechas y el sueldo que ingresa se usan solo para mostrarle el resultado en ese momento. No los guardamos ni los asociamos a usted.</li>
                </ul>
                <p>No usamos herramientas de analítica, publicidad ni seguimiento, y no elaboramos perfiles de los visitantes.</p>

                <h2>3. Para qué los usamos y con qué base</h2>
                <ul>
                    <li><strong>Responder su consulta</strong> y, si usted lo decide, preparar una propuesta de servicios. La base es su consentimiento y las medidas previas a un contrato que usted solicita.</li>
                    <li><strong>Prestar los servicios contratados</strong>, cuando pasa a ser cliente. La base es el contrato y las obligaciones legales de la firma.</li>
                    <li><strong>Mantener el sitio seguro y disponible</strong>, por ejemplo para detener ataques o accesos automatizados. La base es nuestro interés legítimo en proteger el servicio.</li>
                </ul>
                <p>Toda la información que nos comparte sobre su caso está protegida además por el secreto profesional del abogado.</p>

                <h2>4. Con quién se comparten</h2>
                <p>No vendemos ni cedemos sus datos. Solo intervienen los proveedores necesarios para que el sitio y el contacto funcionen:</p>
                <ul>
                    <li><strong>Cloudflare</strong>, que entrega el sitio y lo protege frente a ataques.</li>
                    <li><strong>El proveedor de alojamiento</strong> del servidor donde funciona el sitio.</li>
                    <li><strong>WhatsApp (Meta)</strong>, cuando usted decide escribirnos por ese medio. Esa conversación se rige también por las condiciones y la política de privacidad de WhatsApp.</li>
                    <li><strong>Bunny Fonts</strong>, que sirve las tipografías del sitio; su navegador le solicita los archivos de fuentes y, con ello, comunica su dirección IP.</li>
                </ul>
                <p>Algunos de estos proveedores pueden tratar datos fuera del Ecuador. En esos casos, la transferencia se limita a lo necesario para prestar el servicio y se apoya en las garantías que ofrecen esos proveedores.</p>

                <h2>5. Cuánto tiempo los conservamos</h2>
                <ul>
                    <li>Los registros técnicos se conservan por un período limitado, el necesario para la seguridad del sitio.</li>
                    <li>Las conversaciones de consulta se conservan mientras sean necesarias para atenderle y, si pasa a ser cliente, durante la relación profesional y los plazos que exige la ley.</li>
                </ul>

                <h2>6. Sus derechos</h2>
                <p>La LOPDP le reconoce, entre otros, estos derechos sobre sus datos:</p>
                <ul>
                    <li><strong>Acceso</strong>: saber qué datos suyos tratamos.</li>
                    <li><strong>Rectificación y actualización</strong>: corregir los que sean inexactos o estén incompletos.</li>
                    <li><strong>Eliminación</strong>: pedir que los borremos cuando ya no sean necesarios o retire su consentimiento.</li>
                    <li><strong>Oposición</strong>: oponerse a un tratamiento concreto.</li>
                    <li><strong>Portabilidad</strong>: recibirlos en un formato estructurado.</li>
                    <li><strong>Suspensión del tratamiento</strong> en los casos que prevé la ley.</li>
                    <li><strong>No ser objeto de decisiones automatizadas</strong>: no tomamos decisiones sobre usted basadas solo en tratamientos automatizados.</li>
                </ul>
                <p>Para ejercerlos, escríbanos por WhatsApp@if (! empty($contact['email'])) o por correo@endif indicando qué derecho quiere ejercer. Podemos pedirle que confirme su identidad. Responderemos dentro del plazo que fija la ley. Si considera que no atendimos su solicitud, puede presentar un reclamo ante la Superintendencia de Protección de Datos Personales.</p>

                <h2>7. Seguridad</h2>
                <p>El sitio se sirve solo por conexión cifrada (HTTPS), no guarda cookies propias ni datos de los visitantes, y el acceso a las conversaciones de consulta se limita al equipo de la firma.</p>

                <h2>8. Menores de edad</h2>
                <p>Este sitio está dirigido a personas adultas y a organizaciones. Si un menor de edad necesita asesoría, debe contactarnos a través de su representante legal.</p>

                <h2>9. Cambios en esta política</h2>
                <p>Si cambia la forma en que tratamos los datos, actualizaremos esta página y su fecha de vigencia. Consulte también nuestra <a href="{{ route('cookies') }}">política de cookies</a>.</p>
            </div>
        </article>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
