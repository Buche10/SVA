{{-- Portada de páginas internas: ruta de navegación, H1 e introducción. --}}
<section class="panel-textura text-white pt-32 pb-16 md:pt-40 md:pb-24 overflow-hidden">
    <div class="mx-auto max-w-5xl px-6">
        <nav class="text-xs font-semibold uppercase tracking-widest text-white/70 mb-6" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Inicio</a>
            @if (! empty($parent))
                <span class="mx-2 text-white/30">/</span>
                <a href="{{ $parent['url'] }}" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">{{ $parent['label'] }}</a>
            @endif
            <span class="mx-2 text-white/30">/</span>
            <span class="text-sv-oro">{{ $crumb }}</span>
        </nav>
        @if (! empty($eyebrow))
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro mb-4">{{ $eyebrow }}</p>
        @endif
        <h1 class="display-xl text-white max-w-4xl">{{ $h1 }}</h1>
        @if (! empty($intro))
            <p class="mt-6 text-lg text-white/80 max-w-3xl leading-relaxed">{{ $intro }}</p>
        @endif
    </div>
</section>
