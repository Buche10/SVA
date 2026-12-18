@php
    $heroPhoto = $firm['hero']['photo'] ?? null;
@endphp

<!-- Portada -->
<section id="inicio" class="bg-sv-fondo text-sv-navy-800 border-b border-sv-filete">
    <div class="mx-auto max-w-6xl px-6 py-16 md:py-24 {{ $heroPhoto ? 'grid gap-12 lg:grid-cols-12 items-center' : '' }}">
        <div class="{{ $heroPhoto ? 'lg:col-span-7' : 'max-w-5xl' }}">
            <p class="text-sv-bronce-texto font-semibold tracking-[0.2em] uppercase text-xs mb-6">
                Firma de abogados en Ambato · Cobertura nacional
            </p>
            <h1 class="font-sans font-extrabold tracking-tight leading-[0.95] text-sv-navy-800" style="font-size: clamp(2.75rem, 10vw, 9.25rem);">
                Derecho<br>
                para la era<br>
                de los <span class="inline-block bg-sv-bronce text-sv-navy-800 px-3 py-0.5 rounded-boton">datos.</span>
            </h1>
            <p class="mt-8 text-lg md:text-xl text-sv-tinta-suave max-w-2xl leading-relaxed">
                Protección de datos, gobernanza de IA, derecho empresarial y tecnología, con el rigor de un equipo de abogados en Ambato.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <a href="{{ rtrim((string) config('app.url'), '/') }}/?area=otro#contacto"
                   class="rounded-boton bg-sv-bronce px-8 py-4 font-semibold text-sv-navy-800 hover:opacity-90 transition text-center">
                    Agendar consulta
                </a>
                <a href="{{ rtrim((string) config('app.url'), '/') }}/?area=datos#contacto"
                   class="rounded-boton border border-sv-navy-800 px-8 py-4 font-semibold text-sv-navy-800 hover:bg-sv-navy-800 hover:text-white transition text-center">
                    Diagnóstico LOPDP
                </a>
            </div>
        </div>

        @if (! empty($heroPhoto))
            <div class="lg:col-span-5 relative overflow-hidden rounded-tarjeta border border-sv-filete">
                <img src="{{ $heroPhoto }}" alt="Equipo de Santamaría Velasco &amp; Asociados en Ambato" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-sv-bronce opacity-35 mix-blend-multiply pointer-events-none"></div>
            </div>
        @endif
    </div>
</section>
