@php $cifras = app(\App\Support\Contenido::class)->cifras(); @endphp
@if ($cifras !== [])
    <!-- Franja de cifras: solo cifras reales confirmadas en config/contenido.php -->
    <section class="bg-sv-oro text-sv-navy-900 py-14 md:py-16" aria-label="La firma en cifras">
        <dl class="mx-auto max-w-6xl px-6 grid gap-8 grid-cols-2 {{ [1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3'][count($cifras)] ?? 'lg:grid-cols-4' }}">
            @foreach ($cifras as $c)
                <div class="text-center lg:text-left">
                    <dd class="font-serif text-5xl md:text-6xl font-semibold text-sv-navy-900 leading-none">
                        <span data-contador="{{ (int) $c['valor'] }}">{{ $c['valor'] }}</span>{{ $c['sufijo'] }}
                    </dd>
                    <dt class="mt-3 text-sm text-sv-navy-900/80">{{ $c['etiqueta'] }}</dt>
                </div>
            @endforeach
        </dl>
    </section>
@endif
