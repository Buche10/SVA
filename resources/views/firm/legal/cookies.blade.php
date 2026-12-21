@php
    $siteUrl = rtrim((string) config('app.url'), '/');
@endphp

@extends('layouts.firm', [
    'title' => 'Política de cookies | Santamaría Velasco & Asociados',
    'description' => 'svaconsultores.com no usa cookies propias de analítica, publicidad ni seguimiento. Le explicamos qué cookies técnicas pueden aparecer y cómo controlarlas.',
    'canonical' => $siteUrl.'/cookies',
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')
        @include('firm.partials.page-hero', [
            'crumb' => 'Política de cookies',
            'eyebrow' => 'Información legal',
            'h1' => 'Política de cookies',
            'intro' => 'En resumen: este sitio no usa cookies propias. No hay analítica, publicidad ni seguimiento, y por eso no le pedimos que acepte cookies.',
        ])

        <article class="bg-white py-16 md:py-24">
            <div class="prosa mx-auto max-w-3xl px-6">
                <p class="text-sm">Vigente desde el <time datetime="{{ $firm['updated_at'] }}">{{ \App\Support\SpanishDate::long($firm['updated_at']) }}</time>.</p>

                <h2>Qué son las cookies</h2>
                <p>Son pequeños archivos que un sitio web guarda en su navegador para recordar información entre visitas, por ejemplo una sesión iniciada o sus preferencias.</p>

                <h2>Cookies de este sitio</h2>
                <p>svaconsultores.com <strong>no instala cookies propias</strong>. No tiene inicio de sesión ni formularios, y no usamos herramientas de analítica, publicidad ni redes sociales que dejen cookies en su navegador.</p>

                <h2>Cookies técnicas de terceros</h2>
                <p>Nuestro proveedor de red y seguridad, <strong>Cloudflare</strong>, puede colocar en casos puntuales una cookie técnica estrictamente necesaria (por ejemplo, <code>__cf_bm</code> o <code>cf_clearance</code>) para distinguir visitas reales de tráfico automatizado. No sirve para identificarle ni para publicidad, y caduca en poco tiempo.</p>
                <p>Cuando pulsa un botón de WhatsApp, sale de este sitio. Desde ese momento se aplican las condiciones de WhatsApp.</p>

                <h2>Cómo controlarlas</h2>
                <p>Puede ver y borrar las cookies desde la configuración de su navegador. Bloquear las cookies técnicas de seguridad puede hacer que, en algún caso, se le pida verificar que no es un robot.</p>

                <h2>Más información</h2>
                <p>Para saber cómo tratamos sus datos personales, lea nuestra <a href="{{ route('privacy') }}">política de privacidad</a>.</p>
            </div>
        </article>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
