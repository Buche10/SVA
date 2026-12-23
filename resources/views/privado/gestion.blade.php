@extends('layouts.privado')
@section('titulo', 'Formularios')

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12 space-y-8">
        <h1 class="display-lg">Formularios</h1>

        @if ($problema)
            <p class="rounded-tarjeta border border-red-200 bg-red-50 p-4 text-red-800" role="alert">{{ $problema }}</p>
        @endif

        @foreach ($formularios as $f)
            <a href="{{ route('gestion.formulario', $f) }}" class="block rounded-tarjeta border border-sv-filete bg-white p-6 hover:border-sv-navy-800">
                <span class="block text-lg font-semibold">{{ $f->definicion['titulo'] }}</span>
                <span class="mt-1 block text-sm text-sv-tinta-suave">{{ $f->invitaciones_count }} enlaces · {{ $f->enviados_count }} enviados</span>
            </a>
        @endforeach

        @unless ($problema)
            <form method="post" enctype="multipart/form-data" class="rounded-tarjeta border border-sv-filete bg-white p-6 space-y-4">
                <h2 class="text-lg font-semibold">Cargar un formulario</h2>
                @if ($error)
                    <p class="text-sm font-semibold text-red-700" role="alert">{{ $error }}</p>
                @endif
                <input type="file" name="archivo" required aria-label="Archivo del formulario" class="block w-full text-sm">
                <button class="rounded-boton bg-sv-navy-800 px-6 py-3 font-semibold text-white hover:bg-sv-navy-900">Cargar</button>
            </form>
        @endunless
    </main>
@endsection
