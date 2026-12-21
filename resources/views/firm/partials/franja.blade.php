@php
    $items = array_map(fn (array $area) => $area['title'], array_filter($firm['practice_areas'], fn (array $area) => ! empty($area['url_slug'])));
    $items[] = 'Software a medida';
@endphp

<!-- Franja en movimiento con las áreas -->
<div class="bg-sv-oro text-sv-navy-900 overflow-hidden border-y border-sv-navy-900/10">
    <p class="sr-only">Áreas: {{ implode(', ', $items) }}.</p>
    <div class="franja-mov py-4" aria-hidden="true">
        @foreach ([1, 2] as $copy)
            <ul class="flex shrink-0 items-center">
                @foreach ($items as $item)
                    <li class="flex items-center gap-8 pr-8 whitespace-nowrap font-serif text-2xl md:text-3xl font-semibold">
                        <span>{{ $item }}</span>
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0l2.6 9.4L24 12l-9.4 2.6L12 24l-2.6-9.4L0 12l9.4-2.6z"/></svg>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</div>
