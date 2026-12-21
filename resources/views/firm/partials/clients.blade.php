@if (! empty($firm['clients']))
    <!-- Franja de clientes -->
    <section id="clientes" class="bg-sv-fondo border-y border-sv-filete py-14 scroll-mt-20">
        <div class="mx-auto max-w-6xl px-6 text-center">
            <p class="text-sv-bronce-texto font-semibold tracking-[0.2em] uppercase text-xs mb-8">CONFÍAN EN NOSOTROS</p>
            <div class="flex flex-wrap justify-center items-center gap-x-12 md:gap-x-16 gap-y-10">
                @foreach ($firm['clients'] as $client)
                    @if (empty($client['logo']))
                        <div class="text-center">
                            <span class="block font-serif text-2xl md:text-3xl font-semibold text-sv-navy-800">{{ $client['name'] }}</span>
                            @if (($client['estado'] ?? 'publicado') !== 'publicado')
                                <span class="mt-1 inline-block rounded-full border border-dashed border-sv-oro bg-sv-oro/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sv-navy-900">Borrador · falta logo</span>
                            @endif
                        </div>
                        @continue
                    @endif
                    @php
                        $logoPath = $client['logo'];
                        $webpPath = preg_replace('/\.png$/i', '.webp', $logoPath);
                        $hasWebp = $webpPath !== $logoPath && is_file(public_path(ltrim($webpPath, '/')));
                        $fullLogo = public_path(ltrim($logoPath, '/'));
                        [$width, $height] = is_file($fullLogo) ? (getimagesize($fullLogo) ?: [600, 207]) : [600, 207];
                    @endphp
                    <div class="group focus-within:outline-none">
                        <picture>
                            @if ($hasWebp)
                                <source srcset="{{ $webpPath }}" type="image/webp" />
                            @endif
                            <img src="{{ $logoPath }}"
                                 alt="{{ $client['name'] }}"
                                 width="{{ $width }}"
                                 height="{{ $height }}"
                                 loading="lazy"
                                 class="h-10 md:h-14 w-auto max-w-[180px] md:max-w-[220px] object-contain opacity-80 hover:opacity-100 transition" />
                        </picture>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
