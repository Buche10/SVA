<!-- Áreas de práctica -->
<section id="areas" class="bg-white py-24 scroll-mt-20 border-t border-sv-filete">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-14">
            <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Áreas de práctica</p>
            <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-4xl md:text-5xl mt-3 text-sv-navy-800">
                Derecho y tecnología. <span class="text-sv-bronce-texto">Una</span> estrategia.
            </h2>
            <p class="mt-4 text-sv-tinta-suave leading-relaxed">
                Un enfoque integral que diseña, ordena y protege: combina derecho tradicional, derecho digital, protección de datos e inteligencia artificial soberana en cada área de práctica.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($firm['practice_areas'] as $area)
                <article class="bg-white rounded-tarjeta border border-sv-filete p-7 hover:border-sv-navy-800 transition-colors flex flex-col">
                    <div class="mb-4">
                        @include('firm.icons.' . $area['icon'])
                    </div>
                    <h3 class="font-sans font-bold text-xl text-sv-navy-800">
                        @if (! empty($area['url_slug']))
                            <a href="{{ route('areas.show', $area['url_slug']) }}" class="hover:text-sv-bronce-texto transition">{{ $area['title'] }}</a>
                        @else
                            {{ $area['title'] }}
                        @endif
                    </h3>
                    <p class="mt-2 text-sm text-sv-bronce-texto font-medium">{{ $area['summary'] }}</p>
                    @if (! empty($area['items']))
                        <details class="mt-4 pt-3 border-t border-sv-filete">
                            <summary class="min-h-[44px] list-none cursor-pointer flex items-center justify-between text-sm font-semibold text-sv-navy-800 hover:text-sv-bronce-texto transition [&::-webkit-details-marker]:hidden">
                                <span>Ver servicios</span>
                                <svg class="w-4 h-4 text-sv-bronce-texto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </summary>
                            <ul class="mt-4 space-y-2.5">
                                @foreach ($area['items'] as $it)
                                    <li class="flex gap-2.5 text-sm text-sv-tinta-suave leading-snug">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 bg-sv-bronce"></span>{{ $it }}
                                    </li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                    @if (! empty($area['url_slug']))
                        <div class="mt-auto pt-2">
                            <a href="{{ route('areas.show', $area['url_slug']) }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-sv-bronce-texto hover:text-sv-navy-800 transition">
                                Ver el área
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
