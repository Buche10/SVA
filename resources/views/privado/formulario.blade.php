@extends('layouts.privado')
@section('titulo', $def['titulo'])

@section('content')
    <main class="mx-auto max-w-3xl px-6 pt-10 pb-40">
        <h1 class="display-lg lining-nums">{{ $def['titulo'] }}</h1>
        @if ($def['intro'] !== '')
            <p class="mt-5 text-lg text-sv-tinta-suave leading-relaxed whitespace-pre-line">{{ $def['intro'] }}</p>
        @endif
        <p class="mt-4 text-sm text-sv-tinta-suave">Puede guardar su avance y continuar después con este mismo enlace. Quien tenga el enlace puede ver y cambiar las respuestas hasta que se envíen. Las preguntas con <span class="text-red-700">*</span> son obligatorias.</p>

        @if ($aviso === 'guardado')
            <p class="mt-6 rounded-tarjeta border border-green-300 bg-green-50 p-4 text-green-900" role="status">Avance guardado. Todavía no se ha enviado.</p>
        @elseif ($aviso === 'conflicto')
            <p class="mt-6 rounded-tarjeta border border-amber-300 bg-amber-50 p-4 text-amber-900" role="alert"><strong>Sus cambios aún no se guardaron.</strong> Otra persona guardó este formulario mientras usted lo llenaba. Abajo sigue lo que usted escribió. Abra el enlace en otra pestaña para ver la otra versión y complete aquí lo que falte: al guardar, esta versión la reemplazará.</p>
        @endif

        @if ($errores !== [])
            <div class="mt-6 rounded-tarjeta border border-red-200 bg-red-50 p-4 text-red-800" role="alert">
                <p class="font-semibold">Guardamos su avance, pero todavía no se envió. Revise {{ count($errores) === 1 ? 'esta pregunta' : 'estas '.count($errores).' preguntas' }}:</p>
                <ul class="mt-2 list-disc pl-5 space-y-1 text-sm">
                    @foreach ($preguntas as $p)
                        @isset($errores[$p['id']])
                            <li><a class="underline" href="#p-{{ $p['id'] }}">{{ $p['texto'] }}</a></li>
                        @endisset
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('formulario', $invitacion->token) }}" id="formulario-privado">
            <input type="hidden" name="version" value="{{ $invitacion->version }}">

            @foreach ($def['secciones'] as $s)
                <section class="mt-14">
                    <h2 class="display-md border-t-2 border-sv-bronce pt-6">{{ $s['titulo'] }}</h2>
                    @if ($s['intro'] !== '')
                        <p class="mt-4 text-sv-tinta-suave leading-relaxed whitespace-pre-line">{{ $s['intro'] }}</p>
                    @endif

                    <div class="mt-8 space-y-6">
                        @foreach ($s['preguntas'] as $p)
                            @php
                                $id = $p['id'];
                                $r = $respuestas[$id] ?? null;
                                $error = $errores[$id] ?? null;
                                $describe = trim(($p['ayuda'] !== '' ? "a-{$id} " : '').($error ? "e-{$id}" : ''));
                            @endphp
                            <fieldset id="p-{{ $id }}" class="scroll-mt-6 rounded-tarjeta border bg-white p-5 sm:p-7 {{ $error ? 'border-red-400' : 'border-sv-filete' }}" @if ($describe) aria-describedby="{{ $describe }}" @endif>
                                <legend class="sr-only">{{ $p['texto'] }}{{ $p['obligatoria'] ? ' (obligatoria)' : '' }}</legend>
                                <p class="text-lg font-semibold leading-snug" aria-hidden="true">{{ $p['texto'] }}@if ($p['obligatoria'])<span class="text-red-700"> *</span>@endif</p>
                                @if ($p['ayuda'] !== '')
                                    <p id="a-{{ $id }}" class="mt-2 text-sv-tinta-suave leading-relaxed">{{ $p['ayuda'] }}</p>
                                @endif
                                @if ($error)
                                    <p id="e-{{ $id }}" class="mt-2 text-sm font-semibold text-red-700">{{ $error }}</p>
                                @endif

                                @if ($p['tipo'] === 'texto')
                                    <textarea name="r[{{ $id }}]" rows="4" maxlength="{{ \App\Support\DefinicionFormulario::MAX_TEXTO }}" aria-label="{{ $p['texto'] }}"
                                        class="mt-4 block w-full rounded-boton border-sv-filete bg-white px-4 py-3 text-sv-navy-800 focus:border-sv-navy-800 focus:ring-sv-bronce">{{ "\n".($r ?? '') }}</textarea>
                                @else
                                    @php
                                        $control = $p['tipo'] === 'varias' ? 'checkbox' : 'radio';
                                        $fila = 'flex items-start gap-3 rounded-boton border border-sv-filete px-4 py-3 cursor-pointer has-[:checked]:border-sv-navy-800 has-[:checked]:bg-sv-fondo';
                                        $marca = 'mt-1 shrink-0 text-sv-navy-800 focus:ring-sv-bronce '.($control === 'checkbox' ? 'rounded-boton' : '');
                                    @endphp
                                    <div class="mt-4 space-y-2">
                                        @foreach ($p['opciones'] as $i => $opcion)
                                            <label class="{{ $fila }}">
                                                <input type="{{ $control }}" name="r[{{ $id }}][opciones][]" value="{{ $i }}" @checked(in_array($i, $r['opciones'] ?? [], true)) class="{{ $marca }}">
                                                <span>{{ $opcion }}</span>
                                            </label>
                                        @endforeach
                                        @if ($p['otros'])
                                            <div class="rounded-boton border border-sv-filete px-4 py-3 has-[:checked]:border-sv-navy-800 has-[:checked]:bg-sv-fondo">
                                                <label class="flex items-start gap-3 cursor-pointer">
                                                    <input type="{{ $control }}" name="r[{{ $id }}][opciones][]" value="otros" @checked(($r['otros'] ?? null) !== null) class="{{ $marca }}">
                                                    <span>Otros</span>
                                                </label>
                                                <input type="text" name="r[{{ $id }}][otros]" value="{{ $r['otros'] ?? '' }}" maxlength="{{ \App\Support\DefinicionFormulario::MAX_OTROS }}" placeholder="Escriba cuál" aria-label="Otros: escriba cuál"
                                                    class="mt-2 block w-full rounded-boton border-sv-filete bg-white px-3 py-2 focus:border-sv-navy-800 focus:ring-sv-bronce">
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </fieldset>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="fixed bottom-0 inset-x-0 border-t border-sv-filete bg-white">
                <div class="mx-auto max-w-3xl px-6 py-3 flex gap-3">
                    {{-- Primero «Guardar»: es el botón que activa la tecla Enter. --}}
                    <button type="submit" name="accion" value="guardar" class="flex-1 sm:flex-none whitespace-nowrap rounded-boton border border-sv-navy-800 px-3 sm:px-5 py-3 font-semibold hover:bg-sv-fondo focus-visible:ring-2 ring-sv-bronce ring-offset-2">Guardar avance</button>
                    <button type="submit" name="accion" value="enviar" class="flex-1 sm:flex-none rounded-boton bg-sv-navy-800 px-3 sm:px-8 py-3 font-semibold text-white hover:bg-sv-navy-900 focus-visible:ring-2 ring-sv-bronce ring-offset-2">Enviar</button>
                </div>
            </div>
        </form>
    </main>
    <script>
        (function () {
            var f = document.getElementById('formulario-privado'), pendiente = {{ $aviso === 'conflicto' ? 'true' : 'false' }};
            f.addEventListener('input', function () { pendiente = true; });
            f.addEventListener('submit', function () { pendiente = false; });
            window.addEventListener('beforeunload', function (e) { if (pendiente) { e.preventDefault(); e.returnValue = ''; } });
        })();
    </script>
@endsection
