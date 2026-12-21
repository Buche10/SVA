@php $guias = array_slice(app(\App\Support\Contenido::class)->guias(), 0, 3); @endphp
@if ($guias !== [])
    <!-- Últimas guías del Observatorio LOPDP -->
    <section id="observatorio" class="bg-white py-24 md:py-28 border-t border-sv-filete scroll-mt-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12" data-reveal>
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">Observatorio LOPDP</p>
                    <h2 class="display-lg text-sv-navy-800 mt-4">Guías para <em class="italic text-sv-bronce-texto">cumplir</em> la ley</h2>
                </div>
                <a href="{{ route('observatory') }}" class="shrink-0 inline-flex items-center gap-2 font-semibold text-sv-navy-800 hover:text-sv-bronce-texto transition">
                    Ver todas las guías
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" /></svg>
                </a>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($guias as $guia)
                    @include('firm.partials.guide-card', ['guia' => $guia])
                @endforeach
            </div>
        </div>
    </section>
@endif
