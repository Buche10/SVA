<!-- Equipo -->
<section id="equipo" class="bg-sv-fondo py-24 scroll-mt-20 border-t border-sv-filete">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-14">
            <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">La firma</p>
            <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-4xl md:text-5xl mt-3 text-sv-navy-800">El equipo</h2>
            <p class="mt-4 text-sv-tinta-suave leading-relaxed">
                Un equipo que une trayectoria en litigio, docencia y economía digital con una visión
                centrada en soluciones concretas y compromiso ético.
            </p>
        </div>
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($firm['team'] as $p)
                <article class="bg-white rounded-tarjeta border border-sv-filete overflow-hidden">
                    <div class="relative bg-sv-fondo px-6 pt-6">
                        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-sv-bronce"></div>
                        <img src="{{ $p['photo'] }}" alt="Foto de {{ $p['name'] }}, {{ $p['role'] }}" class="relative z-10 block aspect-square w-full object-cover object-center rounded-tarjeta" />
                    </div>
                    <div class="p-6">
                        <h3 class="font-sans font-bold text-xl text-sv-navy-800">{{ $p['name'] }}</h3>
                        <p class="text-sv-bronce-texto text-sm font-semibold mt-0.5">{{ $p['role'] }}</p>
                        <ul class="mt-3 space-y-1">
                            @foreach ($p['creds'] as $c)
                                <li class="text-xs text-sv-tinta-suave">{{ $c }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-4 text-sm text-sv-tinta-suave leading-relaxed">{{ $p['bio'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
