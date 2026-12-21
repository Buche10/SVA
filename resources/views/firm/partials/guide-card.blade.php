@php $autor = collect($firm['team'])->firstWhere('slug', $guia['autor']); @endphp
<a href="{{ route('observatory.show', $guia['slug']) }}" class="group flex flex-col rounded-tarjeta border border-sv-filete bg-white p-6 md:p-7 hover:border-sv-navy-800 hover:-translate-y-0.5 transition {{ $class ?? '' }}">
    <div class="flex flex-wrap items-center gap-2">
        @foreach ($guia['etiquetas'] ?? [] as $tag)
            <span class="rounded-full bg-sv-fondo border border-sv-filete px-3 py-0.5 text-[11px] font-semibold tracking-wider text-sv-bronce-texto">{{ $tag }}</span>
        @endforeach
        @if ($guia['borrador'])
            <span class="rounded-full border border-dashed border-sv-oro bg-sv-oro/15 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-sv-navy-900">Borrador</span>
        @endif
    </div>
    <h3 class="mt-4 font-serif text-2xl font-semibold leading-tight text-sv-navy-800 group-hover:text-sv-bronce-texto transition">{{ $guia['titulo'] }}</h3>
    <p class="mt-3 text-sm text-sv-tinta-suave leading-relaxed flex-1">{{ $guia['resumen'] }}</p>
    <p class="mt-5 text-xs text-sv-tinta-suave">
        {{ $autor['name'] ?? '' }} · <time datetime="{{ $guia['fecha'] }}">{{ \App\Support\SpanishDate::long($guia['fecha']) }}</time>
    </p>
</a>
