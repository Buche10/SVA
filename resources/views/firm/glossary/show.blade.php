@php
    $area = collect($firm['practice_areas'])->firstWhere('url_slug', $termino['area'] ?? null);
    $titulo = $termino['termino'].(! empty($termino['nombre']) ? ' ('.$termino['nombre'].')' : '');
@endphp

@extends('layouts.firm', [
    'title' => mb_strimwidth('Qué es '.$titulo.' en Ecuador | SV&A', 0, 65, '…'),
    'description' => mb_strimwidth($termino['resumen'], 0, 160, '…'),
    'canonical' => rtrim((string) config('app.url'), '/').'/glosario/'.$termino['slug'],
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')
        @include('firm.partials.page-hero', [
            'crumb' => $termino['termino'],
            'parent' => ['url' => route('glossary'), 'label' => 'Glosario'],
            'eyebrow' => $termino['nombre'] ?? 'Glosario jurídico',
            'h1' => '¿Qué es '.$termino['termino'].'?',
            'intro' => $termino['resumen'],
        ])

        <article class="bg-white py-16 md:py-20">
            <div class="mx-auto max-w-3xl px-6">
                @if ($termino['borrador'])
                    @include('firm.partials.borrador', ['class' => 'mb-10'])
                @endif
                <div class="prosa">{!! $termino['html'] !!}</div>

                @if ($area)
                    <a href="{{ route('areas.show', $area['url_slug']) }}" class="mt-10 flex items-center justify-between gap-4 rounded-tarjeta border border-sv-filete bg-sv-fondo p-5 hover:border-sv-navy-800 transition">
                        <span>
                            <span class="block text-xs font-semibold uppercase tracking-widest text-sv-bronce-texto">Área relacionada</span>
                            <span class="block font-serif text-xl font-semibold text-sv-navy-800 mt-1">{{ $area['title'] }}</span>
                        </span>
                        <svg class="w-5 h-5 text-sv-bronce-texto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" /></svg>
                    </a>
                @endif

                @if ($relacionados !== [])
                    <h2 class="mt-12 font-serif text-2xl font-semibold text-sv-navy-800">Términos relacionados</h2>
                    <div class="mt-4 flex flex-wrap gap-2.5">
                        @foreach ($relacionados as $r)
                            <a href="{{ route('glossary.show', $r['slug']) }}" class="rounded-full border border-sv-filete px-4 py-2 text-sm font-semibold text-sv-navy-800 hover:border-sv-navy-800 transition">{{ $r['termino'] }}</a>
                        @endforeach
                    </div>
                @endif

                <p class="mt-12 text-xs text-sv-tinta-suave">Definición orientativa; no sustituye la asesoría de un abogado sobre su caso.</p>
            </div>
        </article>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
