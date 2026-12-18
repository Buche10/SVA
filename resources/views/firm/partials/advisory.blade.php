<!-- 04 · Asesoría estratégica -->
<section id="asesoria" class="bg-white py-24 md:py-32 scroll-mt-24 border-t border-sv-filete">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-14" data-reveal>
            <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">
                <span class="font-serif text-base">04</span>
                <span class="w-10 h-px bg-sv-bronce" aria-hidden="true"></span>
                <span>Asesoría</span>
            </div>
            <h2 class="display-lg text-sv-navy-800 mt-4">
                Estrategia legal para empresas y <em class="italic text-sv-bronce-texto">sector público</em>
            </h2>
        </div>
        <div class="grid gap-8 md:grid-cols-2">
            @foreach ($firm['advisory'] as $index => $block)
                @php
                    $isDark = $index === 1;
                @endphp
                <div data-reveal class="rounded-tarjeta p-8 md:p-10 {{ $isDark ? 'panel-textura text-white' : 'bg-sv-fondo border border-sv-filete text-sv-navy-800' }}">
                    <p class="text-xs font-semibold tracking-[0.2em] uppercase {{ $isDark ? 'text-sv-bronce' : 'text-sv-bronce-texto' }}">
                        {{ $block['eyebrow'] }}
                    </p>
                    <h3 class="font-serif text-3xl font-medium mt-3 {{ $isDark ? 'text-white' : 'text-sv-navy-800' }}">
                        {{ $block['title'] }}
                    </h3>
                    <ul class="mt-6 space-y-3">
                        @foreach ($block['items'] as $it)
                            <li class="flex gap-3 text-sm leading-relaxed {{ $isDark ? 'text-white/80' : 'text-sv-tinta-suave' }}">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 bg-sv-bronce"></span>{{ $it }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
