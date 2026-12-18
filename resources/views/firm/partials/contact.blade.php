@php
    $contact = $firm['contact'];
    $topics = array_map(fn (array $area) => $area['title'], $firm['practice_areas']);
    $topics[] = 'Software a medida';
    $topics[] = 'Otro tema';
@endphp

<!-- 06 · Contacto -->
<section id="contacto" class="panel-textura text-white py-24 md:py-32 scroll-mt-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-2xl mb-12" data-reveal>
            <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce">
                <span class="font-serif text-base">06</span>
                <span class="w-10 h-px bg-sv-bronce" aria-hidden="true"></span>
                <span>Contacto</span>
            </div>
            <h2 class="display-lg text-white mt-4">
                Hablemos de su <em class="italic text-sv-bronce">caso</em>.
            </h2>
        </div>

        <div class="grid gap-10 lg:grid-cols-12 items-start">
            <div class="lg:col-span-5 rounded-tarjeta border border-white/10 bg-white/5 p-8">
                <div class="w-12 h-12 rounded-tarjeta bg-[#25D366]/15 text-[#25D366] flex items-center justify-center mb-6">
                    @include('firm.icons.whatsapp', ['class' => 'w-7 h-7'])
                </div>
                <p class="text-2xl md:text-3xl font-bold text-white tracking-tight">{{ $contact['whatsapp'] }}</p>
                <p class="mt-2 text-white/80 leading-relaxed">Respuesta directa de un abogado del equipo.</p>
                <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
                   class="mt-6 inline-flex w-full items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-6 py-4 font-semibold text-sv-navy-900 hover:opacity-90 transition focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                    @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                    <span>Abrir WhatsApp</span>
                </a>
            </div>

            <div class="lg:col-span-7 space-y-8">
                <div>
                    <p class="text-sm font-semibold text-white/80 mb-4">¿Sobre qué es su consulta?</p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($topics as $topic)
                            <a href="{{ \App\Support\WhatsApp::link($topic) }}" target="_blank" rel="noopener"
                               class="rounded-full border border-white/20 px-4 min-h-[44px] inline-flex items-center text-sm text-white/90 hover:border-sv-bronce hover:text-sv-bronce transition focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                                {{ $topic }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3 pt-6 border-t border-white/10 text-sm text-white/80">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-sv-bronce shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $contact['city'] }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-sv-bronce shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $contact['coverage'] }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-sv-bronce shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <span>Atención presencial y en línea</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
