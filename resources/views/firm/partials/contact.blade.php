@php
    $contact = $firm['contact'];
    $validValues = array_column($firm['matter_types'], 'value');
    $requestedArea = request()->query('area');
    $defaultArea = $preselectedArea ?? (in_array($requestedArea, $validValues, true) ? $requestedArea : null);
    $selectedArea = old('matter_type', $defaultArea);
@endphp

<!-- Contacto -->
<section id="contacto" class="bg-sv-navy-900 text-white py-24 scroll-mt-20">
    <div class="mx-auto max-w-6xl px-6 grid gap-12 md:grid-cols-2">
        <div>
            <p class="text-sv-bronce font-semibold tracking-widest uppercase text-xs">Contacto</p>
            <h2 class="font-sans font-extrabold tracking-tight leading-[0.95] text-4xl mt-3 text-white">Agende su consulta jurídica</h2>
            <p class="mt-4 text-white/75 leading-relaxed">
                Cuéntenos su caso y le contactamos. Atención en <strong class="text-white">{{ $contact['city'] }}</strong>
                con {{ mb_strtolower($contact['coverage']) }}.
            </p>
            @if (! empty($contact['whatsapp_url']))
                <a href="{{ $contact['whatsapp_url'] }}" target="_blank" rel="noopener"
                   class="mt-8 inline-flex items-center gap-2.5 rounded-boton bg-emerald-600 px-6 py-3.5 font-semibold text-white hover:bg-emerald-700 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Escríbanos por WhatsApp
                </a>
            @endif
            <dl class="mt-6 space-y-2 text-sm text-white/75">
                @if (! empty($contact['whatsapp']))
                    <div><dt class="inline text-sv-bronce font-semibold">WhatsApp: </dt><dd class="inline">{{ $contact['whatsapp'] }}</dd></div>
                @endif
                @if (! empty($contact['email']))
                    <div><dt class="inline text-sv-bronce font-semibold">Correo: </dt><dd class="inline">{{ $contact['email'] }}</dd></div>
                @endif
            </dl>
        </div>

        <div class="rounded-tarjeta bg-white/5 border border-white/10 p-8">
            @if (session('contact_status') === 'sent')
                <div class="text-center py-8">
                    <h3 class="font-sans font-bold text-2xl text-white">Gracias, recibimos su consulta.</h3>
                    <p class="mt-3 text-white/75">Un miembro del equipo le contactará a la brevedad.</p>
                </div>
            @else
                <form method="POST" action="{{ route('contacto.store') }}#contacto" class="space-y-4">
                    @csrf
                    <input name="website" type="text" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" value="" />
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-xs font-semibold text-white/75 mb-1.5">Nombre *</label>
                            <input id="first_name" name="first_name" type="text" required value="{{ old('first_name') }}"
                                   class="w-full rounded-boton bg-white/10 border-white/20 text-white placeholder-white/40 focus:border-sv-bronce focus:ring-sv-bronce" />
                            @error('first_name')
                                <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="last_name" class="block text-xs font-semibold text-white/75 mb-1.5">Apellido</label>
                            <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}"
                                   class="w-full rounded-boton bg-white/10 border-white/20 text-white focus:border-sv-bronce focus:ring-sv-bronce" />
                            @error('last_name')
                                <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-semibold text-white/75 mb-1.5">Correo *</label>
                            <input id="email" name="email" type="email" required value="{{ old('email') }}"
                                   class="w-full rounded-boton bg-white/10 border-white/20 text-white focus:border-sv-bronce focus:ring-sv-bronce" />
                            @error('email')
                                <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-xs font-semibold text-white/75 mb-1.5">Teléfono</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                                   class="w-full rounded-boton bg-white/10 border-white/20 text-white focus:border-sv-bronce focus:ring-sv-bronce" />
                            @error('phone')
                                <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="matter_type" class="block text-xs font-semibold text-white/75 mb-1.5">Tipo de asunto *</label>
                        <select id="matter_type" name="matter_type" required
                                class="w-full rounded-boton bg-white/10 border-white/20 text-white focus:border-sv-bronce focus:ring-sv-bronce">
                            <option value="" class="text-sv-navy-900">Seleccione una opción</option>
                            @foreach ($firm['matter_types'] as $m)
                                <option value="{{ $m['value'] }}" class="text-sv-navy-900" @selected($selectedArea === $m['value'])>{{ $m['label'] }}</option>
                            @endforeach
                        </select>
                        @error('matter_type')
                            <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="message" class="block text-xs font-semibold text-white/75 mb-1.5">Describa su consulta</label>
                        <textarea id="message" name="message" rows="3"
                                  class="w-full rounded-boton bg-white/10 border-white/20 text-white focus:border-sv-bronce focus:ring-sv-bronce">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input name="consent" type="checkbox" value="1" @checked(old('consent'))
                               class="mt-1 rounded-boton border-white/30 bg-white/10 text-sv-bronce focus:ring-sv-bronce" />
                        <span class="text-xs text-white/75 leading-relaxed">
                            Autorizo el tratamiento de mis datos para ser contactado, conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP).
                        </span>
                    </label>
                    @error('consent')
                        <p class="text-xs text-red-300 -mt-2">{{ $message }}</p>
                    @enderror
                    <button type="submit"
                            class="w-full rounded-boton bg-sv-bronce px-8 py-4 font-semibold text-sv-navy-800 hover:opacity-90 transition">
                        Enviar consulta
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>
