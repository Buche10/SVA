@extends('layouts.privado')
@section('titulo', 'Respuestas')

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12">
        <a href="{{ route('gestion.formulario', $invitacion->formulario_id) }}" class="text-sm font-semibold text-sv-bronce-texto print:hidden">← Enlaces</a>
        <h1 class="mt-3 display-md">{{ $def['titulo'] }}</h1>
        <p class="mt-2 text-sv-tinta-suave">{{ $invitacion->etiqueta }} · {{ $invitacion->estado() }}@if ($invitacion->guardado_at) · {{ $invitacion->guardado_at->timezone('America/Guayaquil')->format('d/m/Y H:i') }}@endif</p>

        @foreach ($def['secciones'] as $s)
            <h2 class="mt-10 text-xl font-semibold border-t-2 border-sv-bronce pt-4">{{ $s['titulo'] }}</h2>
            <dl class="mt-4 space-y-5">
                @foreach ($s['preguntas'] as $p)
                    <div>
                        <dt class="font-semibold">{{ $p['texto'] }}</dt>
                        @forelse (\App\Support\DefinicionFormulario::legible($p, $respuestas[$p['id']] ?? null) as $texto)
                            <dd class="mt-1 whitespace-pre-line break-words">{{ $p['tipo'] === 'texto' ? $texto : '• '.$texto }}</dd>
                        @empty
                            <dd class="mt-1 text-sv-tinta-suave">Sin respuesta</dd>
                        @endforelse
                    </div>
                @endforeach
            </dl>
        @endforeach
    </main>
@endsection
