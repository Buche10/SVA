@php $hayGuias = app(\App\Support\Contenido::class)->guias() !== []; @endphp
<!-- Header flotante -->
<header class="fixed top-4 inset-x-4 z-50 pointer-events-none">
    <div id="site-header" class="pointer-events-auto mx-auto max-w-6xl rounded-full bg-white/85 backdrop-blur border border-sv-filete px-5 sm:px-6 py-3 flex items-center justify-between shadow-sm transition-all">
        <a href="{{ route('home') }}#inicio" class="flex items-center gap-3 focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-full">
            <img src="/branding/sv-monograma.png" alt="" width="44" height="44" class="w-11 h-11 rounded-tarjeta shrink-0" />
            <span class="flex flex-col leading-none">
                <span class="font-sans text-base sm:text-lg font-bold text-sv-navy-800">Santamaría Velasco</span>
                <span class="font-serif text-xs font-semibold tracking-[0.2em] uppercase text-sv-bronce-texto mt-0.5 whitespace-nowrap">&amp; Asociados</span>
                <span class="hidden sm:block mt-0.5 text-[10px] uppercase tracking-[0.15em] text-sv-tinta-suave">Soluciones legales y tecnológicas</span>
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-sv-navy-800" aria-label="Navegación principal">
            <a href="{{ route('home') }}#areas" class="hover:text-sv-bronce-texto transition focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-boton">Áreas</a>
            @if (! empty($firm['clients']))
                <a href="{{ route('home') }}#clientes" class="hover:text-sv-bronce-texto transition focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-boton">Clientes</a>
            @endif
            <a href="{{ route('home') }}#equipo" class="hover:text-sv-bronce-texto transition focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-boton">Equipo</a>
            @if ($hayGuias)
                <a href="{{ route('observatory') }}" class="hover:text-sv-bronce-texto transition focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-boton">Observatorio</a>
            @endif
            <a href="{{ route('home') }}#faq" class="hover:text-sv-bronce-texto transition focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-boton">Preguntas</a>
            <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-5 py-2.5 font-semibold text-sv-navy-900 hover:opacity-90 transition focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                @include('firm.icons.whatsapp', ['class' => 'w-4 h-4'])
                <span>Consultar por WhatsApp</span>
            </a>
        </nav>

        <details class="md:hidden relative">
            <summary class="min-h-[44px] list-none cursor-pointer inline-flex items-center gap-2 rounded-full border border-sv-filete px-3.5 py-2 text-sm font-semibold text-sv-navy-800 hover:border-sv-navy-800 transition [&::-webkit-details-marker]:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>Menú</span>
            </summary>
            <nav class="absolute right-0 mt-3 w-64 rounded-tarjeta border border-sv-filete bg-white p-3 shadow-lg flex flex-col gap-1 text-sm font-semibold text-sv-navy-800" aria-label="Navegación móvil">
                <a href="{{ route('home') }}#areas" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Áreas</a>
                @if (! empty($firm['clients']))
                    <a href="{{ route('home') }}#clientes" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Clientes</a>
                @endif
                <a href="{{ route('home') }}#equipo" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Equipo</a>
                @if ($hayGuias)
                    <a href="{{ route('observatory') }}" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Observatorio LOPDP</a>
                @endif
                <a href="{{ route('labor-calculator') }}" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Calculadora laboral</a>
                <a href="{{ route('home') }}#faq" class="min-h-[44px] flex items-center px-3 py-2 rounded-boton hover:bg-sv-fondo">Preguntas</a>
                <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
                   class="mt-1 min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-[#25D366] text-sv-navy-900 font-semibold text-center">
                    @include('firm.icons.whatsapp', ['class' => 'w-4 h-4'])
                    <span>Consultar por WhatsApp</span>
                </a>
            </nav>
        </details>
    </div>
</header>
