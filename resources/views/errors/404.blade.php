<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#1e2b45">
        <meta name="robots" content="noindex">
        <link rel="icon" type="image/png" href="/branding/favicon-64.png">
        <link rel="apple-touch-icon" href="/branding/sv-monograma.png">

        <title>Página no encontrada | Santamaría Velasco &amp; Asociados</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600|source-sans-3:400,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased flex flex-col pb-20 sm:pb-0">
        <main class="flex-1 flex items-center">
            <div class="mx-auto max-w-3xl px-6 py-20 w-full">
                <a href="{{ route('home') }}" class="inline-block bg-sv-navy-logo rounded-tarjeta p-6 mb-10">
                    <img src="/branding/sv-logo-oficial.png" alt="Santamaría Velasco &amp; Asociados" width="236" height="192" class="h-24 w-auto" />
                </a>
                <p class="font-serif text-7xl md:text-8xl texto-contorno text-sv-bronce-texto leading-none mb-4" aria-hidden="true">404</p>
                <h1 class="display-lg text-sv-navy-800">
                    {{ 'No encontramos esta página' }}
                </h1>
                <p class="mt-6 text-lg text-sv-tinta-suave leading-relaxed">
                    {{ 'Es posible que la dirección esté mal escrita o que la página ya no exista.' }}
                </p>
                <div class="mt-10 flex flex-col sm:flex-row sm:items-center gap-4">
                    <a href="{{ route('home') }}"
                       class="rounded-full bg-sv-bronce px-7 py-3.5 font-semibold text-sv-navy-800 hover:opacity-90 transition text-center">
                        {{ 'Ir al inicio' }}
                    </a>
                    <a href="{{ route('home') }}#areas"
                       class="rounded-full border border-sv-navy-800 px-7 py-3.5 font-semibold text-sv-navy-800 hover:bg-sv-navy-800 hover:text-white transition text-center">
                        {{ 'Ver las áreas de práctica' }}
                    </a>
                    <a href="{{ route('home') }}#contacto"
                       class="text-sm font-semibold text-sv-bronce-texto hover:text-sv-navy-800 transition text-center px-3 py-2">
                        {{ 'Agendar una consulta' }}
                    </a>
                </div>
            </div>
        </main>
        @include('firm.partials.mobile-bar')
    </body>
</html>
