<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#1e2b45">
        <meta name="robots" content="noindex, nofollow, noarchive">
        <link rel="icon" type="image/png" href="/branding/favicon-64.png">
        <title>@yield('titulo') | Santamaría Velasco &amp; Asociados</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600|source-sans-3:400,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased">
        <header class="bg-sv-navy-logo">
            <div class="mx-auto max-w-3xl px-6 py-6">
                <img src="/branding/sv-logo-oficial.png" alt="Santamaría Velasco &amp; Asociados" width="236" height="192" class="h-24 w-auto" />
            </div>
        </header>
        @yield('content')
    </body>
</html>
