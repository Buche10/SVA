<!DOCTYPE html>
@php
    $seo = $firm['seo'];
    $pageTitle = $title ?? $seo['title'];
    $pageDescription = $description ?? $seo['description'];
    $pageCanonical = $canonical ?? (rtrim((string) config('app.url'), '/') . '/');
    $ogImage = rtrim((string) config('app.url'), '/') . '/branding/og-image.jpg';
@endphp
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#1e2b45">
        <link rel="icon" type="image/png" href="/branding/favicon-64.png">
        <link rel="apple-touch-icon" href="/branding/sv-monograma.png">

        <title>{{ $pageTitle }}</title>

        {{-- SEO --}}
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="author" content="{{ $seo['site_name'] }}">
        <meta name="robots" content="index, follow, max-image-preview:large">
        <link rel="canonical" href="{{ $pageCanonical }}">
        @if (! empty($seo['google_site_verification']))
            <meta name="google-site-verification" content="{{ $seo['google_site_verification'] }}">
        @endif

        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ $seo['site_name'] }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ $pageCanonical }}">
        <meta property="og:locale" content="es_EC">
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:alt" content="Santamaría Velasco &amp; Asociados, abogados en Ecuador">

        {{-- Twitter --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        <meta name="twitter:image" content="{{ $ogImage }}">

        {{-- Datos estructurados (JSON-LD) — legibles por Google y buscadores de IA --}}
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>

        <!-- Fonts: Cormorant Garamond (nombre de la firma/citas) + Source Sans 3 (titulares y cuerpo) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600|source-sans-3:400,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @yield('content')
    </body>
</html>
