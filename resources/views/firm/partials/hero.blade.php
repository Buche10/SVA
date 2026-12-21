@php
    $heroPhoto = $firm['hero']['photo'] ?? null;
@endphp

<!-- Portada -->
<section id="inicio" class="panel-textura text-white min-h-[88svh] flex items-center overflow-hidden pt-28 pb-16 md:py-32">
    <div class="mx-auto max-w-6xl px-6 w-full grid gap-12 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7">
            <p class="text-sv-oro font-semibold tracking-[0.2em] uppercase text-xs mb-6">
                Abogados en Ecuador · Sede en Ambato
            </p>
            <h1 class="display-xl text-white">
                Derecho para la era de los <em class="italic text-sv-oro">datos</em>.
            </h1>
            <p class="mt-8 text-lg md:text-xl text-white/80 max-w-2xl leading-relaxed">
                Protección de datos, gobernanza de IA, derecho empresarial y tecnología, con el rigor de un equipo de abogados en Ecuador.
            </p>
            <div class="mt-10">
                <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
                   class="group inline-flex items-center gap-3 rounded-full bg-[#25D366] pl-6 pr-3 py-3 font-semibold text-sv-navy-900 hover:opacity-95 transition focus-visible:ring-2 ring-sv-oro ring-offset-2">
                    @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                    <span>Escríbanos por WhatsApp</span>
                    <span class="w-7 h-7 rounded-full bg-sv-navy-900/10 inline-flex items-center justify-center transition-transform group-hover:translate-x-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>
            </div>

            @php $resenas = config('contenido.resenas'); @endphp
            @if (! empty($resenas['nota']) && ! empty($resenas['total']))
                <a href="{{ $resenas['url'] ?: '#' }}" target="_blank" rel="noopener" class="mt-8 inline-flex items-center gap-3 text-sm text-white/80 hover:text-white transition">
                    <span class="flex text-sv-oro" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>
                        @endfor
                    </span>
                    <span><strong class="text-white">{{ number_format((float) $resenas['nota'], 1, ',', '') }}</strong> en Google · {{ $resenas['total'] }} reseñas</span>
                </a>
            @endif
        </div>

        <div class="lg:col-span-5">
            @if (! empty($heroPhoto))
                <div class="relative bg-sv-fondo px-6 pt-6 rounded-tarjeta">
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-sv-oro"></div>
                    <img src="{{ $heroPhoto }}" alt="Equipo de Santamaría Velasco &amp; Asociados en Ambato" class="relative z-10 block aspect-square w-full object-cover object-center rounded-tarjeta" />
                </div>
            @else
                @include('firm.partials.hero-cards')
            @endif
        </div>
    </div>
</section>
