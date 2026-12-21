@php
    $team = array_values($firm['team']);
    $tags = ['LOPDP', 'SEPS', 'Laboral', 'IA'];
@endphp

{{-- Collage de los socios junto al botón de WhatsApp. Las fotos son reales; las etiquetas, áreas de la firma. --}}
<div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
    <div class="absolute -inset-8 rounded-full bg-sv-oro/20 blur-3xl"></div>

    <div class="relative grid grid-cols-2 gap-4">
        @foreach ($team as $index => $p)
            <div class="{{ $index === 0 ? 'row-span-2' : '' }} {{ $index === 1 ? 'translate-y-6' : '' }} {{ $index === 2 ? 'translate-y-6' : '' }} relative overflow-hidden rounded-tarjeta bg-sv-navy-700 shadow-2xl ring-1 ring-white/10">
                <img src="{{ $p['photo'] }}" alt="" loading="eager"
                     class="h-full w-full object-cover object-[50%_20%] {{ $index === 0 ? 'aspect-[3/5]' : 'aspect-square' }}" />
                <div class="absolute inset-0 bg-gradient-to-t from-sv-navy-900/85 via-sv-navy-900/10 to-transparent"></div>
                <p class="absolute bottom-3 left-3 right-3 text-xs font-semibold leading-tight text-white">
                    {{ preg_replace('/^Ab\.\s*/', '', $p['name']) }}
                </p>
            </div>
        @endforeach
    </div>

    <div class="absolute -left-3 top-6 -rotate-[5deg] rounded-tarjeta bg-sv-oro px-4 py-2.5 text-sv-navy-900 shadow-xl">
        <p class="font-serif text-lg font-semibold leading-none">3 socios</p>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] mt-1">le atienden directo</p>
    </div>

    <div class="relative mt-10 flex flex-wrap gap-2">
        @foreach ($tags as $tag)
            <span class="rounded-full border border-sv-oro/50 bg-white/5 px-3.5 py-1 text-xs font-bold tracking-wider text-sv-oro">{{ $tag }}</span>
        @endforeach
    </div>
</div>
