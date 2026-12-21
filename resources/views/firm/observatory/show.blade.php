@extends('layouts.firm', [
    'title' => mb_strimwidth($guia['titulo'], 0, 65, '…'),
    'description' => mb_strimwidth($guia['resumen'], 0, 160, '…'),
    'canonical' => rtrim((string) config('app.url'), '/').'/observatorio/'.$guia['slug'],
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')

        <section class="panel-textura text-white pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden">
            <div class="mx-auto max-w-3xl px-6">
                <nav class="text-xs font-semibold uppercase tracking-widest text-white/70 mb-6" aria-label="Ruta de navegación">
                    <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Inicio</a>
                    <span class="mx-2 text-white/30">/</span>
                    <a href="{{ route('observatory') }}" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Observatorio LOPDP</a>
                </nav>
                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach ($guia['etiquetas'] ?? [] as $tag)
                        <span class="rounded-full border border-sv-oro/50 px-3 py-0.5 text-xs font-semibold tracking-wider text-sv-oro">{{ $tag }}</span>
                    @endforeach
                </div>
                <h1 class="display-lg text-white">{{ $guia['titulo'] }}</h1>
                <p class="mt-6 text-lg text-white/80 leading-relaxed">{{ $guia['resumen'] }}</p>
                @include('firm.partials.byline', ['autorSlug' => $guia['autor'], 'fecha' => $guia['fecha'], 'palabras' => $guia['palabras'], 'dark' => true, 'class' => 'mt-8'])
            </div>
        </section>

        <article class="bg-white py-16 md:py-20">
            <div class="mx-auto max-w-3xl px-6">
                @if ($guia['borrador'])
                    @include('firm.partials.borrador', ['class' => 'mb-10'])
                @endif
                <div class="prosa">{!! $guia['html'] !!}</div>

                <div class="mt-14 rounded-tarjeta panel-textura text-white p-8 flex flex-col sm:flex-row sm:items-center gap-6 justify-between">
                    <p class="font-serif text-2xl leading-snug">¿Tiene dudas sobre su caso?</p>
                    <a href="{{ \App\Support\WhatsApp::link('protección de datos (LOPDP)') }}" target="_blank" rel="noopener"
                       class="shrink-0 inline-flex items-center gap-2.5 rounded-full bg-[#25D366] px-6 py-3 font-semibold text-sv-navy-900 hover:opacity-90 transition">
                        @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                        <span>Consultar por WhatsApp</span>
                    </a>
                </div>
            </div>
        </article>

        @if ($otras !== [])
            <section class="py-16 border-t border-sv-filete">
                <div class="mx-auto max-w-6xl px-6">
                    <h2 class="display-md text-sv-navy-800 mb-8">Más guías del Observatorio</h2>
                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach (array_slice($otras, 0, 2) as $otra)
                            @include('firm.partials.guide-card', ['guia' => $otra])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
