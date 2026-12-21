<!-- Herramientas -->
<section class="bg-sv-fondo py-20 border-t border-sv-filete">
    <div class="mx-auto max-w-4xl px-6">
        <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Herramientas</p>
        <h2 class="display-lg mt-3 mb-8 text-sv-navy-800">Recursos prácticos</h2>
        <div class="rounded-tarjeta bg-white border border-sv-filete p-8 flex flex-col sm:flex-row sm:items-center gap-6">
            <div class="w-12 h-12 shrink-0 text-sv-bronce-texto flex items-center justify-center border border-sv-filete rounded-tarjeta">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-sans font-bold text-xl text-sv-navy-800">Calculadora laboral</h3>
                <p class="mt-1 text-sm text-sv-tinta-suave leading-relaxed">
                    Calcule en un minuto cuánto le corresponde al terminar una relación laboral en Ecuador: décimos, vacaciones, desahucio e indemnización por despido.
                </p>
            </div>
            <a href="{{ route('labor-calculator') }}"
               class="shrink-0 inline-flex items-center justify-center gap-2 rounded-boton bg-sv-navy-800 px-6 py-3 text-sm font-semibold text-white hover:bg-sv-navy-900 transition focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                <span>Calcular mi liquidación</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" /></svg>
            </a>
        </div>
    </div>
</section>
