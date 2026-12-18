<!-- Preguntas frecuentes -->
<section id="faq" class="bg-white py-24 scroll-mt-20 border-t border-sv-filete">
    <div class="mx-auto max-w-3xl px-6">
        <div class="mb-12">
            <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Preguntas frecuentes</p>
            <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-4xl mt-3 text-sv-navy-800">Resolvemos sus dudas</h2>
        </div>
        <div class="space-y-3">
            @foreach ($firm['faqs'] as $f)
                <details class="group rounded-tarjeta border border-sv-filete overflow-hidden" @if ($loop->first) open @endif>
                    <summary class="list-none cursor-pointer w-full px-6 py-5 flex items-center justify-between text-left hover:bg-sv-fondo transition [&::-webkit-details-marker]:hidden">
                        <span class="font-sans font-bold text-lg text-sv-navy-800 pr-4">{{ $f['q'] }}</span>
                        <svg class="w-5 h-5 text-sv-bronce-texto shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="px-6 pb-5 text-sm text-sv-tinta-suave leading-relaxed border-t border-sv-filete">
                        <p class="pt-4">{{ $f['a'] }}</p>
                    </div>
                </details>
            @endforeach
        </div>
        <p class="mt-8 text-xs text-sv-tinta-suave">
            Información actualizada al <time datetime="{{ $firm['updated_at'] }}">{{ \App\Support\SpanishDate::long($firm['updated_at']) }}</time>.
        </p>
    </div>
</section>
