@php
    $porLetra = collect($terminos)->groupBy(fn (array $t) => mb_strtoupper(\Illuminate\Support\Str::ascii(mb_substr($t['termino'], 0, 1))));
@endphp

@extends('layouts.firm', [
    'title' => 'Glosario jurídico de Ecuador: datos, laboral y cooperativas | SV&A',
    'description' => 'Definiciones claras de términos jurídicos del Ecuador: LOPDP, DPO, finiquito, visto bueno, desahucio, SEPS, LAFT y más, por Santamaría Velasco & Asociados.',
    'canonical' => rtrim((string) config('app.url'), '/').'/glosario',
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')
        @include('firm.partials.page-hero', [
            'crumb' => 'Glosario',
            'eyebrow' => 'Conceptos jurídicos',
            'h1' => 'Glosario jurídico de Ecuador',
            'intro' => 'Términos de protección de datos, derecho laboral y cooperativas, explicados en pocas líneas y con enlace al detalle.',
        ])

        <section class="py-16 md:py-24">
            <div class="mx-auto max-w-5xl px-6">
                <nav class="flex flex-wrap gap-2 mb-12" aria-label="Letras">
                    @foreach ($porLetra->keys() as $letra)
                        <a href="#letra-{{ $letra }}" class="w-10 h-10 inline-flex items-center justify-center rounded-tarjeta border border-sv-filete bg-white font-serif text-lg font-semibold text-sv-navy-800 hover:bg-sv-navy-800 hover:text-white transition">{{ $letra }}</a>
                    @endforeach
                </nav>

                @foreach ($porLetra as $letra => $grupo)
                    <div id="letra-{{ $letra }}" class="scroll-mt-28 grid gap-6 md:grid-cols-12 border-t border-sv-filete py-8">
                        <p class="md:col-span-1 font-serif text-4xl font-semibold text-sv-bronce-texto">{{ $letra }}</p>
                        <div class="md:col-span-11 grid gap-4 sm:grid-cols-2">
                            @foreach ($grupo as $t)
                                <a href="{{ route('glossary.show', $t['slug']) }}" class="group rounded-tarjeta border border-sv-filete bg-white p-5 hover:border-sv-navy-800 transition">
                                    <span class="flex items-center gap-2">
                                        <span class="font-sans font-bold text-lg text-sv-navy-800 group-hover:text-sv-bronce-texto transition">{{ $t['termino'] }}</span>
                                        @if ($t['borrador'])
                                            <span class="rounded-full border border-dashed border-sv-oro bg-sv-oro/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">Borrador</span>
                                        @endif
                                    </span>
                                    @if (! empty($t['nombre']))
                                        <span class="block text-xs text-sv-bronce-texto font-semibold mt-0.5">{{ $t['nombre'] }}</span>
                                    @endif
                                    <span class="block text-sm text-sv-tinta-suave mt-2 leading-relaxed">{{ $t['resumen'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
