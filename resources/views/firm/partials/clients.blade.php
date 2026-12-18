@if (! empty($firm['clients']))
    <!-- Franja de clientes -->
    <section id="clientes" class="bg-sv-fondo border-y border-sv-filete py-14 scroll-mt-20">
        <div class="mx-auto max-w-6xl px-6 text-center">
            <p class="text-sv-bronce-texto font-semibold tracking-[0.2em] uppercase text-xs mb-8">CONFÍAN EN NOSOTROS</p>
            <div class="flex flex-wrap justify-center items-center gap-x-14 gap-y-8">
                @foreach ($firm['clients'] as $client)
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
                                 class="h-10 md:h-12 w-auto object-contain grayscale opacity-70 hover:grayscale-0 hover:opacity-100 group-focus-within:grayscale-0 group-focus-within:opacity-100 transition" />
                        </picture>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
