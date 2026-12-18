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
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased scroll-smooth">
        @include('firm.partials.header')

        <section class="bg-sv-fondo py-16 md:py-24 border-b border-sv-filete">
            <div class="mx-auto max-w-5xl px-6">
                <nav class="text-xs font-semibold uppercase tracking-widest text-sv-tinta-suave mb-6" aria-label="Ruta de navegación">
                    <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:text-sv-bronce-texto transition">Inicio</a>
                    <span class="mx-2 text-sv-filete">/</span>
                    <a href="{{ route('home') }}#areas" class="inline-flex items-center min-h-[44px] hover:text-sv-bronce-texto transition">Áreas</a>
                    <span class="mx-2 text-sv-filete">/</span>
                    <span class="text-sv-bronce-texto">{{ $area['title'] }}</span>
                </nav>

                <h1 class="font-sans font-extrabold tracking-tight leading-[0.98] text-4xl md:text-6xl text-sv-navy-800 max-w-4xl">
                    {{ $area['h1'] }}
                </h1>

                <p class="mt-6 text-lg text-sv-tinta-suave max-w-3xl leading-relaxed">
                    {{ $area['intro'] }}
                </p>

                <div class="mt-8">
                    <a href="#contacto" class="inline-flex items-center justify-center rounded-boton bg-sv-bronce px-8 py-4 font-semibold text-sv-navy-800 hover:opacity-90 transition">
                        Agendar consulta
                    </a>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 border-b border-sv-filete">
            <div class="mx-auto max-w-5xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Servicios</p>
                <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-3xl md:text-4xl mt-3 mb-10 text-sv-navy-800">
                    Qué hacemos
                </h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($area['items'] as $item)
                        <div class="rounded-tarjeta border border-sv-filete bg-white p-6 flex items-start gap-3">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 bg-sv-bronce"></span>
                            <p class="text-sv-navy-800 font-medium leading-relaxed">{{ $item }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-sv-fondo py-20 border-b border-sv-filete">
            <div class="mx-auto max-w-3xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Dudas frecuentes</p>
                <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-3xl md:text-4xl mt-3 mb-10 text-sv-navy-800">
                    Preguntas frecuentes
                </h2>
                <div class="space-y-3">
                    @foreach ($area['faqs'] as $faq)
                        <details class="group rounded-tarjeta border border-sv-filete bg-white overflow-hidden" @if ($loop->first) open @endif>
                            <summary class="list-none cursor-pointer w-full px-6 py-5 flex items-center justify-between text-left hover:bg-sv-fondo transition [&::-webkit-details-marker]:hidden">
                                <span class="font-sans font-bold text-lg text-sv-navy-800 pr-4">{{ $faq['q'] }}</span>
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

        <section class="bg-white py-20 border-b border-sv-filete">
            <div class="mx-auto max-w-5xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Práctica integral</p>
                <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-3xl md:text-4xl mt-3 mb-8 text-sv-navy-800">
                    Otras áreas
                </h2>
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

        @include('firm.partials.contact', ['preselectedArea' => $area['slug']])
        @include('firm.partials.footer')
    </div>
@endsection
