@php
    $contact = $firm['contact'];
    $topics = array_map(fn (array $area) => $area['title'], $firm['practice_areas']);
    $topics[] = 'Software a medida';
    $topics[] = 'Otro tema';
    $team = $firm['team'];
@endphp

<!-- 06 · Contacto -->
<section id="contacto" class="panel-textura text-white py-24 md:py-32 scroll-mt-24 overflow-hidden">
    <div class="mx-auto max-w-6xl px-6 grid gap-16 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7">
            <div data-reveal>
                <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro">
                    <span class="font-serif text-base">06</span>
                    <span class="w-10 h-px bg-sv-oro" aria-hidden="true"></span>
                    <span>Contacto</span>
                </div>
                <h2 class="display-lg text-white mt-4">
                    Hablemos de su <em class="italic text-sv-oro">caso</em>.
                </h2>
                <p class="mt-5 text-lg text-white/80 leading-relaxed max-w-xl">
                    Escríbanos por WhatsApp y le responde directamente un abogado del equipo. Sin formularios ni esperas.
                </p>
            </div>

            <div class="mt-10 flex flex-col xl:flex-row xl:items-center gap-5">
                <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
                   class="wa-pulso group inline-flex items-center justify-center gap-3 rounded-full bg-[#25D366] pl-6 pr-3 py-3.5 text-lg font-semibold text-sv-navy-900 hover:opacity-95 transition focus-visible:ring-2 ring-sv-oro ring-offset-2">
                    @include('firm.icons.whatsapp', ['class' => 'w-6 h-6'])
                    <span class="whitespace-nowrap">Escríbanos por WhatsApp</span>
                    <span class="w-8 h-8 rounded-full bg-sv-navy-900/10 inline-flex items-center justify-center transition-transform group-hover:translate-x-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-3" aria-hidden="true">
                        @foreach ($team as $p)
                            <img src="{{ $p['photo'] }}" alt="" width="40" height="40" loading="lazy"
                                 class="w-10 h-10 rounded-full object-cover object-top ring-2 ring-sv-navy-900" />
                        @endforeach
                    </div>
                    <p class="text-sm leading-tight text-white/80">
                        <span class="block font-semibold text-white">{{ $contact['whatsapp'] }}</span>
                        Le atiende un socio de la firma
                    </p>
                </div>
            </div>

            <div class="mt-12">
                <p class="text-sm font-semibold text-white/80 mb-4">¿Sobre qué es su consulta?</p>
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($topics as $topic)
                        <a href="{{ \App\Support\WhatsApp::link($topic) }}" target="_blank" rel="noopener"
                           class="rounded-full border border-white/20 bg-white/5 px-4 min-h-[44px] inline-flex items-center text-sm text-white/90 hover:border-sv-oro hover:bg-sv-oro hover:text-sv-navy-900 transition focus-visible:ring-2 ring-sv-oro ring-offset-2">
                            {{ $topic }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3 mt-10 pt-6 border-t border-white/10 text-sm text-white/80">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-sv-oro shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ $contact['city'] }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-sv-oro shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $contact['coverage'] }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-sv-oro shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>Atención presencial y en línea</span>
                </div>
            </div>
        </div>

        {{-- Visual: así se ve una consulta por WhatsApp (ilustrativo). --}}
        <div class="lg:col-span-5 relative flex justify-center" aria-hidden="true" data-reveal>
            <div class="absolute -inset-6 md:-inset-10 rounded-full bg-sv-oro/25 blur-3xl"></div>
            <div class="absolute right-2 top-10 w-40 h-40 rounded-full border border-sv-oro/40"></div>

            <div class="relative w-full max-w-[320px] rotate-[2deg] rounded-[2.25rem] bg-sv-navy-900 p-2.5 shadow-2xl ring-1 ring-white/15">
                <div class="overflow-hidden rounded-[1.75rem] bg-[#ece5dd]">
                    <div class="flex items-center gap-3 bg-[#075e54] px-4 py-3 text-white">
                        <img src="/branding/sv-monograma.png" alt="" width="36" height="36" class="w-9 h-9 rounded-full bg-white object-contain p-0.5" />
                        <div class="leading-tight">
                            <p class="text-sm font-semibold">Santamaría Velasco &amp; Asociados</p>
                            <p class="text-[11px] text-white/75">en línea</p>
                        </div>
                    </div>

                    <div class="chat-fondo space-y-3 px-3 py-5 min-h-[340px] text-[13px] leading-snug text-[#111b21]">
                        <div class="chat-msg ml-auto max-w-[82%] rounded-lg rounded-tr-none bg-[#d9fdd3] px-3 py-2 shadow-sm" style="--chat-delay: 0.2s">
                            Hola, quisiera una consulta sobre protección de datos (LOPDP).
                            <span class="block text-right text-[10px] text-[#667781] mt-0.5">09:41 ✓✓</span>
                        </div>
                        <div class="chat-msg max-w-[85%] rounded-lg rounded-tl-none bg-white px-3 py-2 shadow-sm" style="--chat-delay: 1.4s">
                            ¡Buenos días! Con gusto. Cuéntenos a qué se dedica su empresa y qué datos de clientes maneja.
                            <span class="block text-right text-[10px] text-[#667781] mt-0.5">09:42</span>
                        </div>
                        <div class="chat-msg max-w-[85%] rounded-lg rounded-tl-none bg-white px-3 py-2 shadow-sm" style="--chat-delay: 2.6s">
                            Con eso le indicamos qué le exige la ley y los siguientes pasos. 📋
                            <span class="block text-right text-[10px] text-[#667781] mt-0.5">09:42</span>
                        </div>
                        <div class="chat-msg chat-escribiendo inline-flex gap-1 rounded-lg rounded-tl-none bg-white px-3 py-3 shadow-sm" style="--chat-delay: 3.6s">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#667781]"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#667781]"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#667781]"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute right-0 -bottom-6 rotate-[-4deg] rounded-tarjeta bg-sv-oro px-4 py-3 text-sv-navy-900 shadow-xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.15em]">Respuesta directa</p>
                <p class="font-serif text-xl font-semibold leading-none mt-1">de un abogado</p>
            </div>
        </div>
    </div>
</section>
