<!-- 03 · El equipo -->
<section id="equipo" class="bg-sv-fondo py-24 md:py-32 scroll-mt-24 border-t border-sv-filete">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-14" data-reveal>
            <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">
                <span class="font-serif text-base">03</span>
                <span class="w-10 h-px bg-sv-bronce" aria-hidden="true"></span>
                <span>El equipo</span>
            </div>
            <h2 class="display-lg text-sv-navy-800 mt-4">
                Socios <em class="italic text-sv-bronce-texto">fundadores</em>
            </h2>
            <p class="mt-4 text-sv-tinta-suave leading-relaxed">
                Un equipo que une trayectoria en litigio, docencia y economía digital con una visión
                centrada en soluciones concretas y compromiso ético.
            </p>
        </div>
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($firm['team'] as $p)
                <article data-reveal class="bg-white rounded-tarjeta border border-sv-filete overflow-hidden">
                    <div class="relative bg-sv-fondo px-6 pt-6">
                        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-sv-bronce"></div>
                        <img src="{{ $p['photo'] }}" alt="Foto de {{ $p['name'] }}, {{ $p['role'] }}" class="relative z-10 block aspect-square w-full object-cover object-center rounded-tarjeta" />
                    </div>
                    <div class="p-6">
                        <p class="text-sv-bronce-texto text-xs font-semibold uppercase tracking-[0.15em]">{{ $p['role'] }}</p>
                        <h3 class="font-serif text-2xl font-semibold text-sv-navy-800 mt-1.5">
                            <a href="{{ route('team.show', $p['slug']) }}" class="hover:text-sv-bronce-texto transition">{{ $p['name'] }}</a>
                        </h3>
                        <ul class="mt-3 space-y-1">
                            @foreach ($p['creds'] as $c)
                                <li class="text-xs text-sv-tinta-suave">{{ $c }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-4 text-sm text-sv-tinta-suave leading-relaxed">{{ $p['bio'] }}</p>
                        <a href="{{ route('team.show', $p['slug']) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-sv-navy-800 hover:text-sv-bronce-texto transition">
                            Ver perfil completo
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
