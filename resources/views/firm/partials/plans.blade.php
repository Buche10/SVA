@php $planes = app(\App\Support\Contenido::class)->planes(); @endphp
@if ($planes !== [])
    <!-- Igualas como planes -->
    <section id="planes" class="bg-sv-fondo py-24 md:py-32 border-t border-sv-filete scroll-mt-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="max-w-2xl mb-14" data-reveal>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">Igualas jurídicas</p>
                <h2 class="display-lg text-sv-navy-800 mt-4">Un abogado de cabecera, <em class="italic text-sv-bronce-texto">cada mes</em></h2>
                <p class="mt-5 text-sv-tinta-suave leading-relaxed">Acompañamiento legal permanente y preventivo con una cuota mensual fija. Elija el plan que se ajusta a su organización y lo adaptamos a sus necesidades.</p>
            </div>

            @if (collect($planes)->contains('borrador', true))
                @include('firm.partials.borrador', ['class' => 'mb-8', 'texto' => 'Los planes y lo que incluye cada uno están pendientes de confirmar por la firma.'])
            @endif

            <div class="grid gap-6 lg:grid-cols-3 items-stretch">
                @foreach ($planes as $plan)
                    @php $dark = $plan['destacado']; @endphp
                    <article data-reveal class="relative flex flex-col rounded-tarjeta p-8 {{ $dark ? 'panel-textura text-white shadow-2xl lg:-my-4 lg:py-12' : 'bg-white border border-sv-filete text-sv-navy-800' }}">
                        @if ($dark)
                            <span class="absolute -top-3 left-8 rounded-full bg-sv-oro px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-sv-navy-900">Más elegido</span>
                        @endif
                        <h3 class="font-serif text-3xl font-semibold {{ $dark ? 'text-white' : 'text-sv-navy-800' }}">{{ $plan['nombre'] }}</h3>
                        <p class="mt-2 text-sm {{ $dark ? 'text-white/75' : 'text-sv-tinta-suave' }}">{{ $plan['para'] }}</p>
                        @if (! empty($plan['precio']))
                            <p class="mt-6 font-serif text-4xl font-semibold {{ $dark ? 'text-sv-oro' : 'text-sv-navy-800' }}">{{ $plan['precio'] }}</p>
                        @endif
                        <ul class="mt-6 space-y-3 flex-1">
                            @foreach ($plan['incluye'] as $item)
                                <li class="flex gap-3 text-sm leading-relaxed {{ $dark ? 'text-white/85' : 'text-sv-tinta-suave' }}">
                                    <svg class="w-5 h-5 shrink-0 {{ $dark ? 'text-sv-oro' : 'text-sv-bronce-texto' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ \App\Support\WhatsApp::link('la '.$plan['nombre']) }}" target="_blank" rel="noopener"
                           class="mt-8 inline-flex items-center justify-center gap-2.5 rounded-full px-6 py-3.5 font-semibold transition {{ $dark ? 'bg-[#25D366] text-sv-navy-900 hover:opacity-90' : 'border border-sv-navy-800 text-sv-navy-800 hover:bg-sv-navy-800 hover:text-white' }}">
                            @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                            <span>Consultar este plan</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
