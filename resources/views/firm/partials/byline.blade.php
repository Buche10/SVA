@php
    $autor = collect($firm['team'])->firstWhere('slug', $autorSlug);
    $minutos = max(1, (int) round(($palabras ?? 0) / 200));
@endphp
@if ($autor)
    <div class="flex items-center gap-4 {{ $class ?? '' }}">
        <img src="{{ $autor['photo'] }}" alt="" width="48" height="48" class="w-12 h-12 rounded-full object-cover object-top ring-2 {{ ($dark ?? false) ? 'ring-sv-oro' : 'ring-sv-filete' }}" />
        <div class="text-sm leading-snug">
            <p>
                Por <a href="{{ route('team.show', $autor['slug']) }}" rel="author" class="font-semibold underline underline-offset-4 {{ ($dark ?? false) ? 'text-white decoration-sv-oro/60' : 'text-sv-navy-800 decoration-sv-bronce' }}">{{ $autor['name'] }}</a>
            </p>
            <p class="{{ ($dark ?? false) ? 'text-white/70' : 'text-sv-tinta-suave' }}">
                <time datetime="{{ $fecha }}">{{ \App\Support\SpanishDate::long($fecha) }}</time>
                @if (! empty($palabras)) · {{ $minutos }} min de lectura @endif
            </p>
        </div>
    </div>
@endif
