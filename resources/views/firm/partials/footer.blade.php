@php
    $contact = $firm['contact'];
    $footerAreas = array_filter($firm['practice_areas'], fn (array $a) => ! empty($a['url_slug']));
    $contenidoPie = app(\App\Support\Contenido::class);
    $hayGuiasPie = $contenidoPie->guias() !== [];
    $hayGlosarioPie = $contenidoPie->glosario() !== [];
@endphp

<!-- Footer -->
<footer class="bg-sv-navy-logo border-t border-white/10 pt-16 pb-10 text-white">
    <div class="mx-auto max-w-6xl px-6 grid gap-12 md:grid-cols-2 lg:grid-cols-12 text-sm text-white/75">
        <div class="lg:col-span-4">
            <a href="{{ route('home') }}#inicio" class="inline-block focus-visible:ring-2 ring-sv-oro ring-offset-2 rounded-tarjeta">
                <img src="/branding/sv-logo-oficial.png" alt="Santamaría Velasco &amp; Asociados" width="236" height="192" class="h-24 w-auto" />
            </a>
            <p class="mt-5 font-serif text-xl text-white">Santamaría Velasco &amp; Asociados</p>
            <p class="mt-1 text-white/60">Abogados en Ecuador · {{ \App\Support\FirmContent::SLOGAN }}</p>
        </div>

        <nav class="lg:col-span-3" aria-label="Áreas de práctica">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro mb-4">Áreas</p>
            <ul class="space-y-2">
                @foreach ($footerAreas as $area)
                    <li><a href="{{ route('areas.show', $area['url_slug']) }}" class="hover:text-white transition">{{ $area['title'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav class="lg:col-span-2" aria-label="La firma">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro mb-4">La firma</p>
            <ul class="space-y-2">
                @foreach ($firm['team'] as $member)
                    <li><a href="{{ route('team.show', $member['slug']) }}" class="hover:text-white transition">{{ preg_replace('/^Ab\.\s*/', '', $member['name']) }}</a></li>
                @endforeach
                <li><a href="{{ route('labor-calculator') }}" class="hover:text-white transition">Calculadora laboral</a></li>
                @if ($hayGuiasPie)
                    <li><a href="{{ route('observatory') }}" class="hover:text-white transition">Observatorio LOPDP</a></li>
                @endif
                @if ($hayGlosarioPie)
                    <li><a href="{{ route('glossary') }}" class="hover:text-white transition">Glosario jurídico</a></li>
                @endif
            </ul>
        </nav>

        <div class="lg:col-span-3">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro mb-4">Contacto</p>
            <ul class="space-y-2">
                <li>
                    <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-white transition">
                        @include('firm.icons.whatsapp', ['class' => 'w-4 h-4 text-[#25D366]'])
                        <span>{{ $contact['whatsapp'] }}</span>
                    </a>
                </li>
                @if (! empty($contact['email']))
                    <li><a href="mailto:{{ $contact['email'] }}" class="hover:text-white transition">{{ $contact['email'] }}</a></li>
                @endif
                <li>
                    @if (! empty($contact['street_address']))
                        {{ $contact['street_address'] }},
                    @endif
                    {{ $contact['city'] }} · {{ $contact['coverage'] }}
                </li>
                @if (! empty($contact['opening_hours_text']))
                    <li>{{ $contact['opening_hours_text'] }}</li>
                @endif
                @if (! empty($contact['map_url']))
                    <li><a href="{{ $contact['map_url'] }}" target="_blank" rel="noopener" class="underline decoration-sv-oro/60 underline-offset-4 hover:text-white transition">Ver en Google Maps</a></li>
                @endif
            </ul>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-6 mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between text-xs text-white/60">
        <p>&copy; {{ substr($firm['updated_at'], 0, 4) }} Santamaría Velasco &amp; Asociados · {{ $contact['city'] }}</p>
        <nav class="flex gap-6" aria-label="Información legal">
            <a href="{{ route('privacy') }}" class="hover:text-white transition">Política de privacidad</a>
            <a href="{{ route('cookies') }}" class="hover:text-white transition">Política de cookies</a>
        </nav>
    </div>
</footer>
