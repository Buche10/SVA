<?php

namespace App\Support;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Cálculo orientativo de una liquidación laboral en Ecuador (Código del Trabajo).
 *
 * Incluye décimo tercero y décimo cuarto proporcionales, vacaciones proporcionales
 * del año de servicio en curso, bonificación por desahucio (art. 185) e
 * indemnización por despido intempestivo (art. 188). No guarda ningún dato.
 */
final class CalculadoraLaboral
{
    public const MOTIVOS = [
        'renuncia' => 'Renuncia voluntaria (desahucio del trabajador)',
        'despido' => 'Despido intempestivo',
        'acuerdo' => 'Terminación por acuerdo entre las partes',
        'otro' => 'Otro motivo (solo valores proporcionales)',
    ];

    public const REGIONES = [
        'sierra' => 'Sierra o Amazonía',
        'costa' => 'Costa o Galápagos',
    ];

    /**
     * @param  array<int, float>  $sbuPorAnio
     */
    public function __construct(private readonly array $sbuPorAnio)
    {
        if ($sbuPorAnio === []) {
            throw new InvalidArgumentException('Falta el salario básico unificado en config/laboral.php.');
        }
    }

    public static function fromConfig(): self
    {
        return new self(config('laboral.sbu', []));
    }

    /**
     * @return array{
     *     anios: float, dias: int, sbu: float, sbu_anio: int, sbu_estimado: bool,
     *     rubros: list<array{concepto: string, detalle: string, valor: float}>, total: float
     * }
     */
    public function calcular(
        DateTimeImmutable $ingreso,
        DateTimeImmutable $salida,
        float $sueldo,
        string $motivo,
        string $region,
        bool $decimoTerceroMensual = false,
        bool $decimoCuartoMensual = false,
    ): array {
        if ($salida < $ingreso) {
            throw new InvalidArgumentException('La fecha de salida no puede ser anterior a la de ingreso.');
        }
        if ($sueldo <= 0) {
            throw new InvalidArgumentException('El sueldo debe ser mayor a cero.');
        }
        if (! array_key_exists($motivo, self::MOTIVOS)) {
            throw new InvalidArgumentException('Motivo de salida no válido.');
        }
        if (! array_key_exists($region, self::REGIONES)) {
            throw new InvalidArgumentException('Región no válida.');
        }

        $diasServicio = $this->dias($ingreso, $salida);
        $anios = $diasServicio / 365;
        [$sbu, $sbuAnio, $sbuEstimado] = $this->sbu((int) $salida->format('Y'));

        $rubros = [];

        // Décimo tercero: período del 1 de diciembre al 30 de noviembre.
        if (! $decimoTerceroMensual) {
            $inicio = $this->inicioPeriodo($salida, 12, 1);
            $dias = min(360, $this->dias(max($inicio, $ingreso), $salida));
            $rubros[] = [
                'concepto' => 'Décimo tercer sueldo proporcional',
                'detalle' => "{$dias} días desde el {$this->fecha(max($inicio, $ingreso))}: sueldo × días ÷ 360",
                'valor' => $sueldo * $dias / 360,
            ];
        }

        // Décimo cuarto: Sierra y Amazonía del 1 de agosto al 31 de julio; Costa y Galápagos del 1 de marzo al último día de febrero.
        if (! $decimoCuartoMensual) {
            $inicio = $region === 'sierra'
                ? $this->inicioPeriodo($salida, 8, 1)
                : $this->inicioPeriodo($salida, 3, 1);
            $dias = min(360, $this->dias(max($inicio, $ingreso), $salida));
            $rubros[] = [
                'concepto' => 'Décimo cuarto sueldo proporcional',
                'detalle' => "{$dias} días desde el {$this->fecha(max($inicio, $ingreso))}: SBU de $".number_format($sbu, 2)." × días ÷ 360",
                'valor' => $sbu * $dias / 360,
            ];
        }

        // Vacaciones del año de servicio en curso: 15 días al año, es decir, 1/24 de lo ganado.
        $aniversario = $this->ultimoAniversario($ingreso, $salida);
        $diasVacaciones = min(360, $this->dias($aniversario, $salida));
        $rubros[] = [
            'concepto' => 'Vacaciones proporcionales no gozadas',
            'detalle' => "{$diasVacaciones} días desde el {$this->fecha($aniversario)}: sueldo × días ÷ 720",
            'valor' => $sueldo * $diasVacaciones / 720,
        ];

        if (in_array($motivo, ['renuncia', 'despido', 'acuerdo'], true)) {
            $rubros[] = [
                'concepto' => 'Bonificación por desahucio (art. 185)',
                'detalle' => '25 % del último sueldo × '.number_format($anios, 2).' años de servicio',
                'valor' => 0.25 * $sueldo * $anios,
            ];
        }

        if ($motivo === 'despido') {
            // Hasta 3 años: 3 sueldos. Más de 3 años: 1 sueldo por año, la fracción cuenta como año completo, hasta 25.
            $meses = $anios <= 3 ? 3 : min(25, (int) ceil($anios));
            $rubros[] = [
                'concepto' => 'Indemnización por despido intempestivo (art. 188)',
                'detalle' => "{$meses} sueldos",
                'valor' => $meses * $sueldo,
            ];
        }

        $rubros = array_map(fn (array $r) => ['valor' => round($r['valor'], 2)] + $r, $rubros);

        return [
            'anios' => round($anios, 2),
            'dias' => $diasServicio,
            'sbu' => $sbu,
            'sbu_anio' => $sbuAnio,
            'sbu_estimado' => $sbuEstimado,
            'rubros' => $rubros,
            'total' => round(array_sum(array_column($rubros, 'valor')), 2),
        ];
    }

    private function dias(DateTimeImmutable $desde, DateTimeImmutable $hasta): int
    {
        return (int) $desde->diff($hasta)->days + 1;
    }

    /** Inicio del período anual (mes/día) que contiene la fecha de salida. */
    private function inicioPeriodo(DateTimeImmutable $salida, int $mes, int $dia): DateTimeImmutable
    {
        $inicio = $salida->setDate((int) $salida->format('Y'), $mes, $dia)->setTime(0, 0);

        return $inicio > $salida ? $inicio->modify('-1 year') : $inicio;
    }

    private function ultimoAniversario(DateTimeImmutable $ingreso, DateTimeImmutable $salida): DateTimeImmutable
    {
        $aniversario = $ingreso;
        while ($aniversario->modify('+1 year') <= $salida) {
            $aniversario = $aniversario->modify('+1 year');
        }

        return $aniversario;
    }

    /** @return array{0: float, 1: int, 2: bool} */
    private function sbu(int $anio): array
    {
        if (isset($this->sbuPorAnio[$anio])) {
            return [(float) $this->sbuPorAnio[$anio], $anio, false];
        }

        $anios = array_keys($this->sbuPorAnio);
        sort($anios);
        $menores = array_filter($anios, fn (int $a) => $a <= $anio);
        $usado = $menores !== [] ? max($menores) : min($anios);

        return [(float) $this->sbuPorAnio[$usado], $usado, true];
    }

    private function fecha(DateTimeImmutable $fecha): string
    {
        return $fecha->format('d/m/Y');
    }
}
