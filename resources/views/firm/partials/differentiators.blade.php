@php
    $differentiators = [
        ['n' => '01', 't' => 'Rigor técnico', 'd' => 'Fundamentación jurídica sólida en cada estrategia y actuación procesal.'],
        ['n' => '02', 't' => 'Enfoque preventivo', 'd' => 'Anticipamos contingencias para blindar a nuestros clientes antes del conflicto.'],
        ['n' => '03', 't' => 'Visión integral y datos', 'd' => 'Derecho, negocio y tecnología al servicio de decisiones basadas en evidencia, no en intuición.'],
    ];
@endphp

<!-- Diferenciadores (fondo oscuro para alternar con las secciones claras) -->
<section class="panel-textura text-white py-24 md:py-28">
    <div class="mx-auto max-w-6xl px-6 grid gap-6 md:grid-cols-3">
        @foreach ($differentiators as $d)
            <div data-reveal class="group rounded-tarjeta border border-white/10 bg-white/[0.03] p-8 hover:border-sv-oro/60 hover:bg-white/[0.06] transition">
                <p class="font-serif text-6xl md:text-7xl font-semibold text-sv-oro leading-none">{{ $d['n'] }}</p>
                <span class="block w-10 h-0.5 bg-sv-oro mt-6 mb-5 transition-all group-hover:w-20" aria-hidden="true"></span>
                <h3 class="font-sans font-bold text-xl text-white mb-2">{{ $d['t'] }}</h3>
                <p class="text-white/75 leading-relaxed">{{ $d['d'] }}</p>
            </div>
        @endforeach
    </div>
</section>
