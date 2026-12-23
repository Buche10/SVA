@extends('layouts.privado')
@section('titulo', 'Respuestas enviadas')

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="display-lg">Gracias por sus respuestas</h1>
        <p class="mt-6 text-lg text-sv-tinta-suave leading-relaxed">Recibimos el formulario «{{ $titulo }}» el {{ $invitacion->enviado_at->timezone('America/Guayaquil')->format('d/m/Y') }} a las {{ $invitacion->enviado_at->timezone('America/Guayaquil')->format('H:i') }}.</p>
        <p class="mt-4 text-sv-tinta-suave">Si necesita corregir algo, pida a la firma que lo reabra.</p>
    </main>
@endsection
