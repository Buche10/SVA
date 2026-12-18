<!-- Header -->
<header class="sticky top-0 z-50 bg-sv-fondo/95 backdrop-blur border-b border-sv-filete">
    <div class="mx-auto max-w-6xl px-6 flex items-center justify-between h-20">
        <a href="{{ route('home') }}#inicio" class="flex items-center gap-3">
            <img src="/branding/sv-logo.svg" alt="Santamaría Velasco &amp; Asociados" class="h-10 w-auto" />
            <span class="flex flex-col leading-none">
                <span class="font-serif text-xl font-semibold text-sv-navy-800">
                    Santamaría Velasco <span class="whitespace-nowrap text-sv-bronce-texto">&amp; Asociados</span>
                </span>
                <span class="hidden sm:block mt-1 text-[10px] uppercase tracking-[0.15em] text-sv-tinta-suave">Soluciones legales e informáticas</span>
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-sv-navy-800" aria-label="Navegación principal">
            <a href="{{ route('home') }}#areas" class="hover:text-sv-bronce-texto transition">Áreas</a>
            @if (! empty($firm['clients']))
                <a href="{{ route('home') }}#clientes" class="hover:text-sv-bronce-texto transition">Clientes</a>
            @endif
            <a href="{{ route('home') }}#equipo" class="hover:text-sv-bronce-texto transition">Equipo</a>
            <a href="{{ route('home') }}#faq" class="hover:text-sv-bronce-texto transition">Preguntas</a>
            <a href="#contacto" class="rounded-boton bg-sv-navy-800 px-5 py-2.5 font-semibold text-white hover:bg-sv-navy-900 transition">
                Agendar consulta
            </a>
        </nav>

        <details class="md:hidden relative">
            <summary class="min-h-[44px] list-none cursor-pointer inline-flex items-center gap-2 rounded-boton border border-sv-filete px-3 py-2 text-sm font-semibold text-sv-navy-800 hover:border-sv-navy-800 transition [&::-webkit-details-marker]:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>Menú</span>
            </summary>
            <nav class="absolute right-0 mt-2 w-56 rounded-tarjeta border border-sv-filete bg-white p-3 shadow-lg flex flex-col gap-1 text-sm font-semibold text-sv-navy-800" aria-label="Navegación móvil">
                <a href="{{ route('home') }}#areas" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Áreas</a>
                @if (! empty($firm['clients']))
                    <a href="{{ route('home') }}#clientes" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Clientes</a>
                @endif
                <a href="{{ route('home') }}#equipo" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Equipo</a>
                <a href="{{ route('home') }}#faq" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Preguntas</a>
                <a href="#contacto" class="mt-1 min-h-[44px] flex items-center justify-center px-3 py-2 rounded-boton bg-sv-navy-800 text-white text-center">
                    Agendar consulta
                </a>
            </nav>
        </details>
    </div>
</header>
