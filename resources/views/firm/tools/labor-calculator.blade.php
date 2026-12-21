@php
    use App\Support\CalculadoraLaboral;
    $siteUrl = rtrim((string) config('app.url'), '/');
    $v = fn (string $key, string $default = '') => e($datos[$key] ?? $default);
    $money = fn (float $n) => '$'.number_format($n, 2, '.', ',');
    $field = 'mt-2 block w-full rounded-boton border-sv-filete bg-white px-4 py-3 text-sv-navy-800 focus:border-sv-navy-800 focus:ring-sv-bronce';
    $label = 'block text-sm font-semibold text-sv-navy-800';
@endphp

@extends('layouts.firm', [
    'title' => 'Calculadora de liquidación laboral en Ecuador | SV&A',
    'description' => 'Calcule gratis su liquidación laboral en Ecuador: décimo tercero, décimo cuarto, vacaciones, bonificación por desahucio e indemnización por despido intempestivo.',
    'canonical' => $siteUrl.'/calculadora-laboral',
])

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased pb-20 sm:pb-0">
        @include('firm.partials.header')
        @include('firm.partials.page-hero', [
            'crumb' => 'Calculadora laboral',
            'eyebrow' => 'Herramienta gratuita',
            'h1' => 'Calculadora de liquidación laboral en Ecuador',
            'intro' => 'Ingrese sus fechas y su último sueldo para estimar lo que le corresponde al terminar la relación laboral, según el Código del Trabajo.',
        ])

        <section class="py-16 md:py-24">
            <div class="mx-auto max-w-6xl px-6 grid gap-10 lg:grid-cols-12 items-start">
                <form method="post" action="{{ route('labor-calculator') }}#resultado" class="lg:col-span-5 rounded-tarjeta border border-sv-filete bg-white p-6 md:p-8 space-y-5">
                    @if ($errores !== [])
                        <div class="rounded-tarjeta border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                            <p class="font-semibold">Revise estos datos:</p>
                            <ul class="mt-2 list-disc pl-5 space-y-1">
                                @foreach ($errores as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="{{ $label }}">Fecha de ingreso
                            <input type="date" name="ingreso" required value="{{ $v('ingreso') }}" class="{{ $field }}" />
                        </label>
                        <label class="{{ $label }}">Fecha de salida
                            <input type="date" name="salida" required value="{{ $v('salida') }}" class="{{ $field }}" />
                        </label>
                    </div>

                    <label class="{{ $label }}">Último sueldo mensual (USD)
                        <input type="number" name="sueldo" required min="1" max="100000" step="0.01" inputmode="decimal" placeholder="Ej.: 650" value="{{ $v('sueldo') }}" class="{{ $field }}" />
                    </label>

                    <label class="{{ $label }}">Motivo de salida
                        <select name="motivo" required class="{{ $field }}">
                            @foreach (CalculadoraLaboral::MOTIVOS as $key => $text)
                                <option value="{{ $key }}" @selected(($datos['motivo'] ?? 'despido') === $key)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </label>

                    <fieldset>
                        <legend class="{{ $label }}">Región donde trabaja</legend>
                        <div class="mt-2 grid grid-cols-2 gap-3">
                            @foreach (CalculadoraLaboral::REGIONES as $key => $text)
                                <label class="flex items-center gap-2.5 rounded-boton border border-sv-filete px-4 py-3 text-sm cursor-pointer has-[:checked]:border-sv-navy-800 has-[:checked]:bg-sv-fondo">
                                    <input type="radio" name="region" value="{{ $key }}" @checked(($datos['region'] ?? 'sierra') === $key) class="text-sv-navy-800 focus:ring-sv-bronce" />
                                    {{ $text }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset class="space-y-2">
                        <legend class="{{ $label }} mb-1">¿Ya los recibe cada mes en el rol de pagos?</legend>
                        <label class="flex items-center gap-2.5 text-sm">
                            <input type="checkbox" name="decimo_tercero_mensual" value="1" @checked(! empty($datos['decimo_tercero_mensual'])) class="rounded-boton text-sv-navy-800 focus:ring-sv-bronce" />
                            Décimo tercer sueldo mensualizado
                        </label>
                        <label class="flex items-center gap-2.5 text-sm">
                            <input type="checkbox" name="decimo_cuarto_mensual" value="1" @checked(! empty($datos['decimo_cuarto_mensual'])) class="rounded-boton text-sv-navy-800 focus:ring-sv-bronce" />
                            Décimo cuarto sueldo mensualizado
                        </label>
                    </fieldset>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-boton bg-sv-navy-800 px-6 py-4 font-semibold text-white hover:bg-sv-navy-900 transition focus-visible:ring-2 ring-sv-bronce ring-offset-2">
                        Calcular
                    </button>
                    <p class="text-xs text-sv-tinta-suave leading-relaxed">
                        No guardamos ni enviamos estos datos: se usan solo para mostrarle el resultado en esta página.
                    </p>
                </form>

                <div id="resultado" class="lg:col-span-7 scroll-mt-28">
                    @if ($resultado !== null)
                        <div class="rounded-tarjeta panel-textura text-white p-6 md:p-10">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sv-oro">Total estimado</p>
                            <p class="mt-3 font-serif text-5xl md:text-6xl font-semibold text-sv-oro">{{ $money($resultado['total']) }}</p>
                            <p class="mt-3 text-sm text-white/70">
                                {{ number_format($resultado['anios'], 2) }} años de servicio · SBU {{ $resultado['sbu_anio'] }}: {{ $money($resultado['sbu']) }}
                            </p>

                            <dl class="mt-8 divide-y divide-white/10 border-y border-white/10">
                                @foreach ($resultado['rubros'] as $rubro)
                                    <div class="py-4 flex items-start justify-between gap-6">
                                        <dt>
                                            <span class="block font-semibold text-white">{{ $rubro['concepto'] }}</span>
                                            <span class="block text-xs text-white/60 mt-1">{{ $rubro['detalle'] }}</span>
                                        </dt>
                                        <dd class="font-semibold text-white whitespace-nowrap">{{ $money($rubro['valor']) }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            @if ($resultado['sbu_estimado'])
                                <p class="mt-6 rounded-tarjeta bg-sv-oro/15 p-4 text-sm text-white/90">
                                    Aún no tenemos cargado el salario básico del año de su salida; usamos el de {{ $resultado['sbu_anio'] }}.
                                </p>
                            @endif

                            <a href="{{ \App\Support\WhatsApp::link('mi liquidación laboral (total estimado '.$money($resultado['total']).')') }}" target="_blank" rel="noopener"
                               class="mt-8 inline-flex items-center gap-2.5 rounded-full bg-[#25D366] px-7 py-3.5 font-semibold text-sv-navy-900 hover:opacity-90 transition">
                                @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
                                <span>Revisar mi caso con un abogado</span>
                            </a>
                        </div>
                    @else
                        <div class="rounded-tarjeta border border-dashed border-sv-filete bg-white/60 p-8 md:p-10">
                            <p class="font-serif text-3xl text-sv-navy-800">¿Qué incluye el cálculo?</p>
                            <ul class="mt-6 space-y-4 text-sv-tinta-suave leading-relaxed">
                                <li><strong class="text-sv-navy-800">Décimo tercer y décimo cuarto sueldo</strong> proporcionales al período en curso, si no los recibe cada mes.</li>
                                <li><strong class="text-sv-navy-800">Vacaciones no gozadas</strong> del año de servicio en curso: 15 días por año.</li>
                                <li><strong class="text-sv-navy-800">Bonificación por desahucio</strong>: 25 % del último sueldo por cada año de servicio (art. 185 del Código del Trabajo).</li>
                                <li><strong class="text-sv-navy-800">Indemnización por despido intempestivo</strong>: 3 sueldos hasta 3 años de servicio; después, 1 sueldo por año, hasta 25 (art. 188).</li>
                            </ul>
                        </div>
                    @endif

                    <div class="mt-6 text-xs text-sv-tinta-suave leading-relaxed space-y-2">
                        <p><strong>Cálculo orientativo.</strong> No sustituye la revisión de un abogado. No incluye sueldos o comisiones pendientes, horas extra, fondos de reserva, días adicionales de vacaciones por antigüedad, utilidades ni descuentos o préstamos. Casos especiales (embarazo, discapacidad, dirigentes sindicales) tienen indemnizaciones distintas.</p>
                        <p>Salario básico unificado usado según el año de salida. Actualizado al <time datetime="{{ $firm['updated_at'] }}">{{ \App\Support\SpanishDate::long($firm['updated_at']) }}</time>.</p>
                    </div>
                </div>
            </div>
        </section>

        @include('firm.partials.footer')
        @include('firm.partials.mobile-bar')
    </div>
@endsection
