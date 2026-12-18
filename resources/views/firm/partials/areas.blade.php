<!-- 01 · Áreas de práctica (índice tipográfico) -->
<section id="areas" class="bg-sv-fondo py-24 md:py-32 scroll-mt-24 border-t border-sv-filete">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-3xl mb-14" data-reveal>
            <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">
                <span class="font-serif text-base">01</span>
                <span class="w-10 h-px bg-sv-bronce" aria-hidden="true"></span>
                <span>Áreas de práctica</span>
            </div>
            <h2 class="display-lg text-sv-navy-800 mt-4">
                Derecho y tecnología. <em class="italic text-sv-bronce-texto">Una</em> estrategia.
            </h2>
            <p class="mt-5 text-sv-tinta-suave leading-relaxed">
                Un enfoque integral que diseña, ordena y protege: combina derecho tradicional, derecho digital, protección de datos e inteligencia artificial soberana en cada área de práctica.
            </p>
        </div>

        <div class="border-b border-sv-filete">
            @foreach ($firm['practice_areas'] as $index => $area)
                @php
                    $num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                @if (! empty($area['url_slug']))
                    <a href="{{ route('areas.show', $area['url_slug']) }}" data-reveal
                       class="area-row group border-t border-sv-filete py-6 px-3 min-h-[72px] flex items-center justify-between gap-6 focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                        <div class="flex items-baseline gap-5 md:gap-8 min-w-0">
                            <span class="font-serif text-lg text-sv-bronce-texto shrink-0">{{ $num }}</span>
                            <span class="area-title display-md text-sv-navy-800 transition-colors">{{ $area['title'] }}</span>
                        </div>
                        <div class="flex items-center gap-6 shrink-0">
                            <span class="hidden lg:inline text-sm text-sv-tinta-suave max-w-xs truncate">{{ $area['summary'] }}</span>
                            <svg class="w-5 h-5 text-sv-bronce-texto transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                @else
                    <div data-reveal class="border-t border-sv-filete py-6 px-3 min-h-[72px] flex items-center justify-between gap-6">
                        <div class="flex items-baseline gap-5 md:gap-8 min-w-0">
                            <span class="font-serif text-lg text-sv-bronce-texto shrink-0">{{ $num }}</span>
                            <span class="display-md text-sv-navy-800/75">{{ $area['title'] }}</span>
                        </div>
                        <span class="rounded-full border border-sv-filete bg-white px-3.5 py-1 text-xs font-semibold text-sv-bronce-texto shrink-0">
                            Próximamente
                        </span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
