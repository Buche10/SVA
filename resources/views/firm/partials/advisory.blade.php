<!-- Asesoría estratégica -->
<section id="asesoria" class="bg-sv-navy-800 text-white py-24 scroll-mt-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-14">
            <p class="text-sv-bronce font-semibold tracking-widest uppercase text-xs">Consultoría y asesoramiento</p>
            <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-4xl mt-3 text-white">Estrategia legal para empresas y sector público</h2>
        </div>
        <div class="grid gap-8 md:grid-cols-2">
            @foreach ($firm['advisory'] as $block)
                <div class="rounded-tarjeta bg-white/5 border border-white/10 p-8">
                    <p class="text-sv-bronce text-xs font-semibold tracking-widest uppercase">{{ $block['eyebrow'] }}</p>
                    <h3 class="font-sans font-bold text-2xl mt-2 text-white">{{ $block['title'] }}</h3>
                    <ul class="mt-5 space-y-2.5">
                        @foreach ($block['items'] as $it)
                            <li class="flex gap-2.5 text-sm text-white/75 leading-snug">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 bg-sv-bronce"></span>{{ $it }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
