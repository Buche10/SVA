<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#1e2b45">
        <meta name="robots" content="noindex">

        <title>Página no encontrada | Santamaría Velasco &amp; Asociados</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600|source-sans-3:400,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased flex flex-col">
        <header class="border-b border-sv-filete bg-sv-fondo">
            <div class="mx-auto max-w-6xl px-6 flex items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="/branding/sv-logo.svg" alt="Santamaría Velasco &amp; Asociados" class="h-10 w-auto" />
                    <span class="flex flex-col leading-none">
                        <span class="font-serif text-xl font-semibold text-sv-navy-800">
                            Santamaría Velasco <span class="whitespace-nowrap text-sv-bronce-texto">&amp; Asociados</span>
                        </span>
                        <span class="hidden sm:block mt-1 text-[10px] uppercase tracking-[0.15em] text-sv-tinta-suave">Soluciones legales e informáticas</span>
                    </span>
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center">
            <div class="mx-auto max-w-3xl px-6 py-20">
                <p class="text-sv-bronce-texto font-semibold tracking-[0.2em] uppercase text-xs mb-4">Error 404</p>
                <h1 class="font-sans font-extrabold tracking-tight leading-[0.95] text-4xl md:text-6xl text-sv-navy-800">
                    {{ 'No encontramos esta página' }}
                </h1>
                <p class="mt-6 text-lg text-sv-tinta-suave leading-relaxed">
                    {{ 'Es posible que la dirección esté mal escrita o que la página ya no exista.' }}
                </p>
                <div class="mt-10 flex flex-col sm:flex-row sm:items-center gap-4">
                    <a href="{{ route('home') }}"
                       class="rounded-boton bg-sv-bronce px-7 py-3.5 font-semibold text-sv-navy-800 hover:opacity-90 transition text-center">
                        {{ 'Ir al inicio' }}
                    </a>
                    <a href="{{ route('home') }}#areas"
                       class="rounded-boton border border-sv-navy-800 px-7 py-3.5 font-semibold text-sv-navy-800 hover:bg-sv-navy-800 hover:text-white transition text-center">
                        {{ 'Ver las áreas de práctica' }}
                    </a>
                    <a href="{{ route('home') }}#contacto"
                       class="text-sm font-semibold text-sv-bronce-texto hover:text-sv-navy-800 transition text-center px-3 py-2">
                        {{ 'Agendar una consulta' }}
                    </a>
                </div>
            </div>
        </main>
    </body>
</html>
