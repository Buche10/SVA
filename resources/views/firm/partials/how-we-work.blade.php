@php
    $steps = [
        ['t' => 'Escríbanos', 'd' => 'Cuéntenos su caso por WhatsApp. Le responde directamente un abogado del equipo.'],
        ['t' => 'Diagnóstico', 'd' => 'Revisamos su situación y le explicamos qué exige la ley, qué riesgos tiene y cuáles son sus opciones.'],
        ['t' => 'Plan y acompañamiento', 'd' => 'Ejecutamos la estrategia acordada y le acompañamos hasta cerrar el caso o cumplir la norma.'],
    ];
@endphp

<!-- Cómo trabajamos -->
<section id="como-trabajamos" class="panel-textura text-white py-24 md:py-32 scroll-mt-24 overflow-hidden">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-16" data-reveal>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro">Cómo trabajamos</p>
            <h2 class="display-lg text-white mt-4">
                Tres pasos, <em class="italic text-sv-oro">cero</em> rodeos.
            </h2>
        </div>

        <ol class="relative grid gap-12 md:grid-cols-3 md:gap-8">
            <li class="hidden md:block absolute top-8 left-8 right-8 h-px bg-gradient-to-r from-sv-oro via-sv-oro/40 to-transparent" aria-hidden="true"></li>
            @foreach ($steps as $index => $step)
                <li data-reveal class="relative">
                    <span class="relative z-10 flex w-16 h-16 items-center justify-center rounded-full bg-sv-oro font-serif text-3xl font-semibold text-sv-navy-900 shadow-lg ring-8 ring-sv-navy-900">
                        {{ $index + 1 }}
                    </span>
                    <h3 class="mt-6 font-sans font-bold text-2xl text-white">{{ $step['t'] }}</h3>
                    <p class="mt-2 text-white/75 leading-relaxed max-w-xs">{{ $step['d'] }}</p>
                </li>
            @endforeach
        </ol>

        <div class="mt-16" data-reveal>
            <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2.5 rounded-full bg-[#25D366] px-7 py-3.5 font-semibold text-sv-navy-900 hover:opacity-90 transition focus-visible:ring-2 ring-sv-oro ring-offset-2">
                @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                <span>Empezar por WhatsApp</span>
            </a>
        </div>
    </div>
</section>
