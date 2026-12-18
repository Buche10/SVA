@if (! empty($firm['clients']))
    <!-- Franja de clientes -->
    <section id="clientes" class="bg-sv-navy-800 text-white py-14 scroll-mt-20">
        <div class="mx-auto max-w-6xl px-6">
            <p class="text-sv-bronce font-semibold tracking-[0.2em] uppercase text-xs mb-8">Confían en nosotros</p>
            <div class="flex flex-wrap items-center gap-8">
                @foreach ($firm['clients'] as $client)
                    <div class="w-28 h-28 flex items-center justify-center rounded-tarjeta overflow-hidden">
                        <img src="{{ $client['logo'] }}" alt="{{ $client['name'] }}" width="112" height="112" loading="lazy" class="w-28 h-28 object-contain" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
