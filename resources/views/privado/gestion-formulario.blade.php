@php $boton = 'rounded-boton border border-sv-filete px-4 py-2 text-sm font-semibold hover:border-sv-navy-800'; @endphp
@extends('layouts.privado')
@section('titulo', 'Enlaces')

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12 space-y-8">
        <div>
            <a href="{{ route('gestion.inicio') }}" class="text-sm font-semibold text-sv-bronce-texto">← Formularios</a>
            <h1 class="mt-3 display-md">{{ $def['titulo'] }}</h1>
            <a href="{{ route('gestion.csv', $formulario) }}" class="mt-4 inline-block {{ $boton }}">Descargar respuestas para Excel</a>
        </div>

        <form method="post" action="{{ route('gestion.invitar', $formulario) }}" class="rounded-tarjeta border border-sv-filete bg-white p-6">
            <label class="block font-semibold">Crear un enlace para
                <input type="text" name="etiqueta" required maxlength="120" placeholder="Empresa o persona" class="mt-2 block w-full rounded-boton border-sv-filete px-4 py-3 font-normal focus:border-sv-navy-800 focus:ring-sv-bronce">
            </label>
            <button class="mt-4 rounded-boton bg-sv-navy-800 px-6 py-3 font-semibold text-white hover:bg-sv-navy-900">Crear enlace</button>
        </form>

        @foreach ($invitaciones as $i)
            <section class="rounded-tarjeta border border-sv-filete bg-white p-6">
                <h2 class="text-lg font-semibold">{{ $i->etiqueta }}</h2>
                <p class="text-sm text-sv-tinta-suave">{{ $i->estado() }}@if ($i->guardado_at) · último guardado {{ $i->guardado_at->timezone('America/Guayaquil')->format('d/m/Y H:i') }}@endif</p>
                @unless ($i->anulado_at)
                    <input type="text" readonly value="{{ route('formulario', $i->token) }}" onfocus="this.select()" aria-label="Enlace de {{ $i->etiqueta }}" class="mt-3 block w-full rounded-boton border-sv-filete bg-sv-fondo px-3 py-2 text-sm">
                @endunless
                <form method="post" action="{{ route('gestion.cambiar', $i) }}" class="mt-4 flex flex-wrap gap-3">
                    @if ($i->guardado_at)
                        <a href="{{ route('gestion.respuestas', $i) }}" class="{{ $boton }}">Ver respuestas</a>
                    @endif
                    @if ($i->enviado_at)
                        <button name="accion" value="reabrir" class="{{ $boton }}">Reabrir para corregir</button>
                    @endif
                    @if ($i->anulado_at)
                        <button name="accion" value="activar" class="{{ $boton }}">Volver a activar</button>
                    @else
                        <button name="accion" value="anular" class="{{ $boton }} text-red-700">Anular enlace</button>
                    @endif
                </form>
            </section>
        @endforeach

        <details class="text-sm text-sv-tinta-suave">
            <summary class="cursor-pointer">Eliminar este formulario</summary>
            <form method="post" action="{{ route('gestion.eliminar', $formulario) }}" class="mt-3 space-y-3">
                <label class="block">Se borrarán sus enlaces y todas las respuestas. Escriba ELIMINAR para confirmar.
                    <input type="text" name="confirmar" required pattern="ELIMINAR" autocomplete="off" class="mt-2 block rounded-boton border-sv-filete px-3 py-2">
                </label>
                <button class="{{ $boton }} text-red-700">Eliminar</button>
            </form>
        </details>
    </main>
@endsection
