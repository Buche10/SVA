@php
    $areaCanonical = rtrim((string) config('app.url'), '/') . '/areas/' . $area['url_slug'];
    $otherAreas = array_filter(
        $firm['practice_areas'],
        fn (array $item) => ! empty($item['url_slug']) && $item['slug'] !== $area['slug']
    );
@endphp

@extends('layouts.firm', [
    'title' => $area['seo_title'],
    'description' => $area['seo_description'],
    'canonical' => $areaCanonical,
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased scroll-smooth pb-20 sm:pb-0">
        @include('firm.partials.reading-thread')
        @include('firm.partials.header')

        <section class="panel-textura text-white pt-32 pb-20 md:py-32">
            <div class="mx-auto max-w-5xl px-6">
                <nav class="text-xs font-semibold uppercase tracking-widest text-white/70 mb-6" aria-label="Ruta de navegación">
                    <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Inicio</a>
                    <span class="mx-2 text-white/30">/</span>
                    <a href="{{ route('home') }}#areas" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Áreas</a>
                    <span class="mx-2 text-white/30">/</span>
                    <span class="text-sv-oro">{{ $area['title'] }}</span>
                </nav>

                <h1 class="display-xl text-white max-w-4xl">{{ $area['h1'] }}</h1>

                <p class="mt-6 text-lg text-white/80 max-w-3xl leading-relaxed">{{ $area['intro'] }}</p>

                @if ($detalle)
                    @include('firm.partials.byline', ['autorSlug' => $detalle['autor'], 'fecha' => $detalle['fecha'], 'palabras' => $detalle['palabras'], 'dark' => true, 'class' => 'mt-8'])
                @endif

                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <a href="{{ \App\Support\WhatsApp::link($area['title']) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 font-semibold text-sv-navy-900 hover:opacity-90 transition focus-visible:ring-2 ring-sv-oro ring-offset-2">
                        @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                        <span>Consultar por WhatsApp</span>
                    </a>
                    @if ($area['slug'] === 'laboral')
                        <a href="{{ route('labor-calculator') }}"
                           class="inline-flex items-center gap-2 rounded-full border border-white/30 px-7 py-4 font-semibold text-white hover:border-sv-oro hover:text-sv-oro transition">
                            Calcular mi liquidación
                        </a>
                    @endif
                </div>
            </div>
        </section>

        @if ($detalle)
            <article class="bg-white py-20 md:py-24 border-b border-sv-filete">
                <div class="mx-auto max-w-3xl px-6">
                    @if ($detalle['borrador'])
                        @include('firm.partials.borrador', ['class' => 'mb-10'])
                    @endif
                    <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Guía completa</p>
                    <div class="prosa mt-2">
                        {!! $detalle['html'] !!}
                    </div>
                </div>
            </article>
        @endif

        <section class="bg-white py-24 border-b border-sv-filete">
            <div class="mx-auto max-w-5xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Servicios</p>
                <h2 class="display-lg text-sv-navy-800 mt-3 mb-10">Qué hacemos</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($area['items'] as $index => $item)
                        <div class="rounded-tarjeta border border-sv-filete bg-white p-6 flex items-baseline gap-4">
                            <span class="font-serif text-xl text-sv-bronce-texto shrink-0">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="text-sv-navy-800 font-medium leading-relaxed">{{ $item }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-sv-fondo py-24 border-b border-sv-filete">
            <div class="mx-auto max-w-3xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Dudas frecuentes</p>
                <h2 class="display-lg text-sv-navy-800 mt-3 mb-10">Preguntas frecuentes</h2>
                <div class="space-y-3">
                    @foreach ([...$area['faqs'], ...($detalle['faqs'] ?? [])] as $index => $faq)
                        <details class="group rounded-tarjeta border border-sv-filete bg-white overflow-hidden" @if ($loop->first) open @endif>
                            <summary class="min-h-[44px] list-none cursor-pointer w-full px-6 py-5 flex items-center justify-between text-left hover:bg-sv-fondo transition [&::-webkit-details-marker]:hidden">
                                <span class="flex items-baseline gap-4 pr-4">
                                    <span class="font-serif text-base text-sv-bronce-texto shrink-0">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="font-sans font-bold text-lg text-sv-navy-800">{{ $faq['q'] }}</span>
                                </span>
                                <svg class="w-5 h-5 text-sv-bronce-texto shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </summary>
                            <div class="px-6 pb-5 text-sm text-sv-tinta-suave leading-relaxed border-t border-sv-filete">
                                <p class="pt-4">{{ $faq['a'] }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>
                <p class="mt-8 text-xs text-sv-tinta-suave">
                    Información actualizada al <time datetime="{{ $firm['updated_at'] }}">{{ \App\Support\SpanishDate::long($firm['updated_at']) }}</time>.
                </p>
            </div>
        </section>

        <section class="bg-white py-24 border-b border-sv-filete">
            <div class="mx-auto max-w-5xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Práctica integral</p>
                <h2 class="display-lg text-sv-navy-800 mt-3 mb-8">Otras áreas</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($otherAreas as $other)
                        <a href="{{ route('areas.show', $other['url_slug']) }}"
                           class="rounded-tarjeta border border-sv-filete bg-white p-5 font-semibold text-sv-navy-800 hover:border-sv-navy-800 hover:text-sv-bronce-texto transition">
                            {{ $other['title'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        @include('firm.partials.contact')
        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
