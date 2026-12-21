@php
    $siteUrl = rtrim((string) config('app.url'), '/');
    $shortName = preg_replace('/^Ab\.\s*/', '', $member['name']);
    $others = array_filter($firm['team'], fn (array $m) => $m['slug'] !== $member['slug']);
@endphp

@extends('layouts.firm', [
    'title' => $shortName.' | Santamaría Velasco & Asociados',
    'description' => mb_strimwidth($member['bio'], 0, 158, '…'),
    'canonical' => $siteUrl.'/equipo/'.$member['slug'],
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased scroll-smooth pb-20 sm:pb-0">
        @include('firm.partials.header')

        <section class="panel-textura text-white pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden">
            <div class="mx-auto max-w-6xl px-6 grid gap-12 lg:grid-cols-12 items-center">
                <div class="lg:col-span-7 order-2 lg:order-1">
                    <nav class="text-xs font-semibold uppercase tracking-widest text-white/70 mb-6" aria-label="Ruta de navegación">
                        <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Inicio</a>
                        <span class="mx-2 text-white/30">/</span>
                        <a href="{{ route('home') }}#equipo" class="inline-flex items-center min-h-[44px] hover:text-sv-oro transition">Equipo</a>
                        <span class="mx-2 text-white/30">/</span>
                        <span class="text-sv-oro">{{ $shortName }}</span>
                    </nav>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro">{{ $member['role'] }}</p>
                    <h1 class="display-xl text-white mt-4">{{ $member['name'] }}</h1>
                    <p class="mt-6 text-lg text-white/80 leading-relaxed max-w-2xl">{{ $member['bio'] }}</p>

                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2.5 rounded-full bg-[#25D366] px-7 py-3.5 font-semibold text-sv-navy-900 hover:opacity-90 transition focus-visible:ring-2 ring-sv-oro ring-offset-2">
                            @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                            <span>Escríbanos por WhatsApp</span>
                        </a>
                        @if (! empty($member['linkedin']))
                            <a href="{{ $member['linkedin'] }}" target="_blank" rel="noopener me"
                               class="inline-flex items-center gap-2 rounded-full border border-white/30 px-6 py-3.5 font-semibold text-white hover:border-sv-oro hover:text-sv-oro transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 110-4.13 2.06 2.06 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                                <span>LinkedIn</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-5 order-1 lg:order-2">
                    <div class="relative mx-auto max-w-sm">
                        <div class="absolute -inset-6 rounded-full bg-sv-oro/20 blur-3xl" aria-hidden="true"></div>
                        <div class="relative bg-sv-fondo px-6 pt-6 rounded-tarjeta">
                            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-sv-oro rounded-b-tarjeta" aria-hidden="true"></div>
                            <img src="{{ $member['photo'] }}" alt="Foto de {{ $member['name'] }}" class="relative z-10 block aspect-[3/4] w-full object-cover object-top rounded-tarjeta" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 md:py-28 border-b border-sv-filete">
            <div class="mx-auto max-w-6xl px-6 grid gap-12 md:grid-cols-2">
                <div>
                    <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Formación</p>
                    <h2 class="display-md text-sv-navy-800 mt-3 mb-6">Estudios y certificaciones</h2>
                    <ul class="space-y-3">
                        @foreach ($member['creds'] as $cred)
                            <li class="flex gap-3 text-sv-navy-800 leading-relaxed">
                                <span class="mt-2.5 h-1.5 w-1.5 shrink-0 bg-sv-bronce" aria-hidden="true"></span>{{ $cred }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                @if (! empty($member['focus']))
                    <div>
                        <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">En la firma</p>
                        <h2 class="display-md text-sv-navy-800 mt-3 mb-6">Áreas a su cargo</h2>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($member['focus'] as $focus)
                                <span class="rounded-full border border-sv-filete bg-sv-fondo px-4 py-2 text-sm font-semibold text-sv-navy-800">{{ $focus }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section class="bg-sv-fondo py-20 border-b border-sv-filete">
            <div class="mx-auto max-w-6xl px-6">
                <p class="text-sv-bronce-texto font-semibold tracking-widest uppercase text-xs">Socios fundadores</p>
                <h2 class="display-md text-sv-navy-800 mt-3 mb-8">El resto del equipo</h2>
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ($others as $other)
                        <a href="{{ route('team.show', $other['slug']) }}" class="group flex items-center gap-5 rounded-tarjeta border border-sv-filete bg-white p-5 hover:border-sv-navy-800 transition">
                            <img src="{{ $other['photo'] }}" alt="" width="72" height="72" loading="lazy" class="w-[72px] h-[72px] rounded-full object-cover object-top" />
                            <span>
                                <span class="block font-serif text-xl font-semibold text-sv-navy-800 group-hover:text-sv-bronce-texto transition">{{ $other['name'] }}</span>
                                <span class="block text-sm text-sv-tinta-suave mt-1">{{ $other['role'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
