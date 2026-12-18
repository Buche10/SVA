@php
    $differentiators = [
        ['t' => 'Rigor técnico', 'd' => 'Fundamentación jurídica sólida en cada estrategia y actuación procesal.', 'i' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ['t' => 'Enfoque preventivo', 'd' => 'Anticipamos contingencias para blindar a nuestros clientes antes del conflicto.', 'i' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
        ['t' => 'Visión integral', 'd' => 'Derecho, negocio y tecnología al servicio de decisiones de alto impacto.', 'i' => 'M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
        ['t' => 'Decisiones basadas en datos', 'd' => 'Estrategia respaldada en datos reales y herramientas tecnológicas: decidimos con evidencia, no con intuición.', 'i' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
    ];
@endphp

<!-- Diferenciadores -->
<section class="bg-sv-fondo">
    <div class="mx-auto max-w-6xl px-6 py-20 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($differentiators as $d)
            <div class="border-l-2 border-sv-bronce pl-5">
                <div class="mb-4 text-sv-bronce-texto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $d['i'] }}" />
                    </svg>
                </div>
                <h3 class="font-sans font-bold text-xl text-sv-navy-800 mb-2">{{ $d['t'] }}</h3>
                <p class="text-sv-tinta-suave leading-relaxed">{{ $d['d'] }}</p>
            </div>
        @endforeach
    </div>
</section>
