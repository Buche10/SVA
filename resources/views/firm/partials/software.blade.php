@php
    $software = $firm['software'];
    $title = $software['title'];
    $highlight = $software['highlight'];
    $pos = mb_strpos($title, $highlight);
    $before = $pos !== false ? mb_substr($title, 0, $pos) : $title;
    $after = $pos !== false ? mb_substr($title, $pos + mb_strlen($highlight)) : '';
@endphp

<!-- 02 · Software a medida -->
<section id="software" class="bg-white py-24 md:py-32 border-t border-sv-filete scroll-mt-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="panel-textura text-white rounded-tarjeta p-8 md:p-14 grid gap-12 lg:grid-cols-12 items-center" data-reveal>
            <div class="lg:col-span-7">
                <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce mb-4">
                    <span class="font-serif text-base">02</span>
                    <span class="w-10 h-px bg-sv-bronce" aria-hidden="true"></span>
                    <span>Software</span>
                </div>
                <h2 class="display-lg text-white">
                    @if ($pos !== false)
                        {{ $before }}<em class="italic text-sv-bronce">{{ $highlight }}</em>{{ $after }}
                    @else
                        {{ $title }}
                    @endif
                </h2>
                <p class="mt-5 text-white/80 leading-relaxed max-w-xl">
                    {{ $software['text'] }}
                </p>
                <div class="mt-8">
                    <a href="{{ \App\Support\WhatsApp::link('software a medida') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2.5 rounded-full bg-[#25D366] px-7 py-3.5 font-semibold text-sv-navy-900 hover:opacity-90 transition focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                        @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                        <span>Consultar por WhatsApp</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5" aria-hidden="true">
                <div class="rounded-tarjeta bg-white/95 text-sv-navy-800 p-6 shadow-2xl border border-white/20">
                    <div class="flex items-center gap-2 pb-4 border-b border-sv-filete">
                        <span class="w-2.5 h-2.5 rounded-full bg-sv-bronce"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-sv-filete"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-sv-filete"></span>
                    </div>
                    <div class="mt-5 space-y-3">
                        <div class="h-3 w-2/3 bg-sv-navy-800/15 rounded-boton"></div>
                        <div class="h-2.5 w-full bg-sv-filete rounded-boton"></div>
                        <div class="h-2.5 w-5/6 bg-sv-filete rounded-boton"></div>
                        <div class="h-2.5 w-4/6 bg-sv-bronce/40 rounded-boton"></div>
                        <div class="pt-3 grid grid-cols-2 gap-3">
                            <div class="h-12 bg-sv-fondo border border-sv-filete rounded-boton"></div>
                            <div class="h-12 bg-sv-fondo border border-sv-filete rounded-boton"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
