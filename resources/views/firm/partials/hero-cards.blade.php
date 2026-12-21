@php
    $checklist = [
        ['t' => 'Registro de actividades de tratamiento', 'ok' => true],
        ['t' => 'Avisos de privacidad y consentimientos', 'ok' => true],
        ['t' => 'Contratos con encargados', 'ok' => true],
        ['t' => 'Protocolo ante vulneraciones', 'ok' => false],
    ];
    $areas = [
        ['t' => 'LOPDP', 'd' => 'Protección de datos'],
        ['t' => 'SEPS', 'd' => 'Cooperativas'],
        ['t' => 'Laboral', 'd' => 'Empleadores'],
    ];
@endphp

{{-- Visual de portada: un panel de cumplimiento ilustrativo (sin fotos). --}}
<div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
    <div class="absolute -inset-10 rounded-full bg-sv-oro/15 blur-3xl"></div>

    <div class="relative rounded-tarjeta bg-white text-sv-navy-800 shadow-2xl ring-1 ring-white/20 p-6 md:p-7 rotate-[1.5deg]">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-sv-bronce-texto">Plan de cumplimiento</p>
                <p class="font-serif text-2xl font-semibold mt-1">Ley de datos · LOPDP</p>
            </div>
            <div class="relative w-16 h-16 shrink-0">
                <svg viewBox="0 0 36 36" class="w-16 h-16 -rotate-90">
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="#ece7df" stroke-width="4" />
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="#e8b130" stroke-width="4" stroke-linecap="round" stroke-dasharray="73 100" pathLength="100" class="hero-anillo" />
                </svg>
                <span class="absolute inset-0 flex items-center justify-center text-sm font-bold">75%</span>
            </div>
        </div>

        <ul class="mt-6 space-y-3">
            @foreach ($checklist as $item)
                <li class="flex items-center gap-3 text-sm">
                    @if ($item['ok'])
                        <span class="w-6 h-6 shrink-0 rounded-full bg-sv-navy-800 text-sv-oro flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <span>{{ $item['t'] }}</span>
                    @else
                        <span class="w-6 h-6 shrink-0 rounded-full border-2 border-dashed border-sv-oro"></span>
                        <span class="text-sv-tinta-suave">{{ $item['t'] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    <div class="relative -mt-4 ml-6 md:ml-10 grid grid-cols-3 gap-3 -rotate-[1deg]">
        @foreach ($areas as $a)
            <div class="rounded-tarjeta border border-white/15 bg-sv-navy-700/90 backdrop-blur px-4 py-3 shadow-xl">
                <p class="font-serif text-xl font-semibold text-sv-oro leading-none">{{ $a['t'] }}</p>
                <p class="mt-1.5 text-[11px] text-white/75 leading-tight">{{ $a['d'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="absolute -top-5 -left-3 md:-left-6 flex items-center gap-2.5 rounded-full bg-[#25D366] pl-2 pr-4 py-2 text-sv-navy-900 shadow-xl -rotate-[3deg]">
        <span class="w-7 h-7 rounded-full bg-white/90 flex items-center justify-center">
            @include('firm.icons.whatsapp', ['class' => 'w-4 h-4 text-[#128C7E]'])
        </span>
        <span class="text-xs font-bold leading-tight">Le responde<br>un abogado</span>
    </div>
</div>
