@php $casos = app(\App\Support\Contenido::class)->casos(); @endphp
@if ($casos !== [])
    <!-- Casos con resultado, publicados con permiso del cliente -->
    <section id="casos" class="bg-white py-24 md:py-28 border-t border-sv-filete scroll-mt-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="max-w-2xl mb-12" data-reveal>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-bronce-texto">Casos</p>
                <h2 class="display-lg text-sv-navy-800 mt-4">Resultados <em class="italic text-sv-bronce-texto">con números</em></h2>
            </div>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($casos as $caso)
                    <article data-reveal class="flex flex-col rounded-tarjeta border border-sv-filete bg-sv-fondo p-7">
                        @if ($caso['borrador'])
                            @include('firm.partials.borrador', ['class' => 'mb-4', 'texto' => 'Falta el permiso del cliente.'])
                        @endif
                        <p class="text-xs font-semibold uppercase tracking-widest text-sv-bronce-texto">{{ $caso['sector'] }}</p>
                        <p class="mt-3 font-serif text-5xl font-semibold text-sv-navy-800 leading-none">{{ $caso['cifra'] }}</p>
                        <h3 class="mt-3 font-bold text-lg text-sv-navy-800">{{ $caso['resultado'] }}</h3>
                        <dl class="mt-4 space-y-3 text-sm text-sv-tinta-suave leading-relaxed flex-1">
                            <div><dt class="font-semibold text-sv-navy-800">El problema</dt><dd>{{ $caso['problema'] }}</dd></div>
                            <div><dt class="font-semibold text-sv-navy-800">Lo que hicimos</dt><dd>{{ $caso['solucion'] }}</dd></div>
                        </dl>
                        @if (! empty($caso['cita']))
                            <blockquote class="mt-5 border-l-2 border-sv-bronce pl-4 text-sm italic text-sv-navy-800">“{{ $caso['cita'] }}”
                                <footer class="mt-1 not-italic text-xs text-sv-tinta-suave">{{ $caso['autor_cita'] }} · {{ $caso['cliente'] }}</footer>
                            </blockquote>
                        @else
                            <p class="mt-5 text-xs font-semibold text-sv-navy-800">{{ $caso['cliente'] }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
