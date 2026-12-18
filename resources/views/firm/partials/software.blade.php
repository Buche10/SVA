@php
    $software = $firm['software'];
    $title = $software['title'];
    $highlight = $software['highlight'];
    $pos = mb_strpos($title, $highlight);
    $before = $pos !== false ? mb_substr($title, 0, $pos) : $title;
    $after = $pos !== false ? mb_substr($title, $pos + mb_strlen($highlight)) : '';
@endphp

<!-- Software a medida -->
<section id="software" class="bg-sv-navy-800 text-white py-20">
    <div class="mx-auto max-w-6xl px-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-10">
        <div class="max-w-3xl">
            <p class="text-sv-bronce font-semibold tracking-widest uppercase text-xs">Desarrollo y cumplimiento</p>
            <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-3xl md:text-5xl mt-3 text-white">
                @if ($pos !== false)
                    {{ $before }}<span class="text-sv-bronce">{{ $highlight }}</span>{{ $after }}
                @else
                    {{ $title }}
                @endif
            </h2>
            <p class="mt-5 text-white/80 leading-relaxed max-w-2xl">
                {{ $software['text'] }}
            </p>
            @if (! empty($software['items']))
                <ul class="mt-6 grid gap-2.5 sm:grid-cols-2">
                    @foreach ($software['items'] as $it)
                        <li class="flex gap-2.5 text-sm text-white/80 leading-snug">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 bg-sv-bronce"></span>{{ $it }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="shrink-0">
            <a href="{{ rtrim((string) config('app.url'), '/') }}/?area=software#contacto"
               class="inline-flex items-center justify-center rounded-boton bg-sv-bronce px-8 py-4 font-semibold text-sv-navy-800 hover:opacity-90 transition">
                {{ $software['cta'] }}
            </a>
        </div>
    </div>
</section>
