@php
    $tags = ['datos' => 'LOPDP', 'ia' => 'IA', 'empresarial' => 'SENADI'];
    $areasBySlug = collect($firm['practice_areas'])->keyBy('slug');
    $featured = collect(['datos', 'ia', 'empresarial'])
        ->map(fn (string $slug) => $areasBySlug->get($slug))
        ->filter()
        ->values();
    $rotations = ['rotate-[-3deg]', 'rotate-[2deg] translate-x-4', 'rotate-[-1.5deg]'];
@endphp

<div class="hidden lg:flex flex-col gap-4 relative" aria-hidden="true">
    @foreach ($featured as $index => $card)
        <div class="bg-white/95 text-sv-navy-800 rounded-tarjeta shadow-2xl p-6 border border-sv-filete/60 {{ $rotations[$index] ?? '' }}">
            <div class="flex items-center justify-between gap-3 mb-2">
                <span class="font-serif text-xl font-semibold text-sv-navy-800">{{ $card['title'] }}</span>
                <span class="rounded-full bg-sv-fondo border border-sv-filete px-3 py-0.5 text-[11px] font-semibold tracking-wider text-sv-bronce-texto">
                    {{ $tags[$card['slug']] ?? '' }}
                </span>
            </div>
            <p class="text-sm text-sv-tinta-suave leading-snug">{{ $card['summary'] }}</p>
        </div>
    @endforeach
</div>
