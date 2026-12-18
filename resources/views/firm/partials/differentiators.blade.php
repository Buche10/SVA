@php
    $differentiators = [
        ['n' => '01', 't' => 'Rigor técnico', 'd' => 'Fundamentación jurídica sólida en cada estrategia y actuación procesal.'],
        ['n' => '02', 't' => 'Enfoque preventivo', 'd' => 'Anticipamos contingencias para blindar a nuestros clientes antes del conflicto.'],
        ['n' => '03', 't' => 'Visión integral y datos', 'd' => 'Derecho, negocio y tecnología al servicio de decisiones basadas en evidencia, no en intuición.'],
    ];
@endphp

<!-- Diferenciadores -->
<section class="bg-sv-fondo py-24 md:py-32">
    <div class="mx-auto max-w-6xl px-6 grid gap-12 md:grid-cols-3">
        @foreach ($differentiators as $d)
            <div data-reveal class="border-t border-sv-filete pt-6">
                <p class="font-serif text-4xl text-sv-bronce-texto mb-4">{{ $d['n'] }}</p>
                <h3 class="font-sans font-bold text-xl text-sv-navy-800 mb-2">{{ $d['t'] }}</h3>
                <p class="text-sv-tinta-suave leading-relaxed">{{ $d['d'] }}</p>
            </div>
        @endforeach
    </div>
</section>
