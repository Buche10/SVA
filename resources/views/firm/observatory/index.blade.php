@extends('layouts.firm', [
    'title' => 'Observatorio LOPDP: guías de protección de datos en Ecuador | SV&A',
    'description' => 'Guías prácticas y actualizadas sobre la Ley Orgánica de Protección de Datos Personales del Ecuador, escritas por los abogados de Santamaría Velasco & Asociados.',
    'canonical' => rtrim((string) config('app.url'), '/').'/observatorio',
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')
        @include('firm.partials.page-hero', [
            'crumb' => 'Observatorio LOPDP',
            'eyebrow' => 'Guías con fecha y autor',
            'h1' => 'Observatorio LOPDP',
            'intro' => 'Lo que necesita saber sobre la ley de protección de datos del Ecuador, explicado de forma práctica por nuestros abogados y actualizado cuando cambia la norma.',
        ])

        <section class="py-16 md:py-24">
            <div class="mx-auto max-w-6xl px-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($guias as $guia)
                    @include('firm.partials.guide-card', ['guia' => $guia])
                @endforeach
            </div>
            <div class="mx-auto max-w-6xl px-6 mt-12 flex flex-wrap gap-4">
                <a href="{{ route('glossary') }}" class="inline-flex items-center gap-2 rounded-full border border-sv-navy-800 px-6 py-3 font-semibold text-sv-navy-800 hover:bg-sv-navy-800 hover:text-white transition">Ver el glosario jurídico</a>
                <a href="{{ route('areas.show', 'proteccion-de-datos-lopdp') }}" class="inline-flex items-center gap-2 rounded-full border border-sv-filete px-6 py-3 font-semibold text-sv-navy-800 hover:border-sv-navy-800 transition">Servicio de protección de datos</a>
            </div>
        </section>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
