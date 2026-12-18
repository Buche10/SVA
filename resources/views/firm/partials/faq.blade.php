<!-- 05 · Preguntas frecuentes -->
<section id="faq" class="bg-white py-24 md:py-32 scroll-mt-24 border-t border-sv-filete">
    <div class="mx-auto max-w-3xl px-6">
        <div class="mb-12" data-reveal>
            <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">
                <span class="font-serif text-base">05</span>
                <span class="w-10 h-px bg-sv-bronce" aria-hidden="true"></span>
                <span>Preguntas</span>
            </div>
            <h2 class="display-lg text-sv-navy-800 mt-4">
                Resolvemos sus <em class="italic text-sv-bronce-texto">dudas</em>
            </h2>
        </div>
        <div class="space-y-3">
            @foreach ($firm['faqs'] as $index => $f)
                <details class="group rounded-tarjeta border border-sv-filete overflow-hidden" @if ($loop->first) open @endif>
                    <summary class="min-h-[44px] list-none cursor-pointer w-full px-6 py-5 flex items-center justify-between text-left hover:bg-sv-fondo transition [&::-webkit-details-marker]:hidden">
                        <span class="flex items-baseline gap-4 pr-4">
                            <span class="font-serif text-base text-sv-bronce-texto shrink-0">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-sans font-bold text-lg text-sv-navy-800">{{ $f['q'] }}</span>
                        </span>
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
