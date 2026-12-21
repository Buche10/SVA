<?php

namespace Tests\Unit;

use App\Support\CalculadoraLaboral;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class CalculadoraLaboralTest extends TestCase
{
    private function calc(): CalculadoraLaboral
    {
        return new CalculadoraLaboral([2025 => 470.0, 2026 => 482.0]);
    }

    private function rubro(array $r, string $inicio): float
    {
        foreach ($r['rubros'] as $rubro) {
            if (str_starts_with($rubro['concepto'], $inicio)) {
                return $rubro['valor'];
            }
        }
        $this->fail("No se encontró el rubro {$inicio}");
    }

    public function test_despido_with_more_than_three_years_counts_fraction_as_full_year(): void
    {
        $r = $this->calc()->calcular(
            new DateTimeImmutable('2021-03-01'), new DateTimeImmutable('2026-06-30'), 1000, 'despido', 'sierra'
        );

        // 5,33 años -> 6 sueldos.
        $this->assertSame(6000.0, $this->rubro($r, 'Indemnización'));
        $this->assertEqualsWithDelta(0.25 * 1000 * $r['anios'], $this->rubro($r, 'Bonificación'), 2);
        // Décimo tercero desde el 1/12/2025 al 30/06/2026: 212 días.
        $this->assertEqualsWithDelta(1000 * 212 / 360, $this->rubro($r, 'Décimo tercer'), 0.01);
        // Décimo cuarto Sierra desde el 1/8/2025: 334 días con SBU 2026.
        $this->assertEqualsWithDelta(482 * 334 / 360, $this->rubro($r, 'Décimo cuarto'), 0.01);
        // Vacaciones desde el aniversario 1/3/2026: 122 días.
        $this->assertEqualsWithDelta(1000 * 122 / 720, $this->rubro($r, 'Vacaciones'), 0.01);
        $this->assertSame(round(array_sum(array_column($r['rubros'], 'valor')), 2), $r['total']);
    }

    public function test_despido_under_three_years_pays_three_salaries_and_caps_at_25(): void
    {
        $corto = $this->calc()->calcular(new DateTimeImmutable('2025-01-01'), new DateTimeImmutable('2026-01-31'), 800, 'despido', 'costa');
        $this->assertSame(2400.0, $this->rubro($corto, 'Indemnización'));

        $largo = $this->calc()->calcular(new DateTimeImmutable('1990-01-01'), new DateTimeImmutable('2026-01-31'), 800, 'despido', 'costa');
        $this->assertSame(20000.0, $this->rubro($largo, 'Indemnización'));
    }

    public function test_otro_motivo_only_has_proportional_values_and_monthly_decimos_are_skipped(): void
    {
        $r = $this->calc()->calcular(
            new DateTimeImmutable('2024-05-10'), new DateTimeImmutable('2026-04-15'), 600, 'otro', 'costa', true, true
        );

        $this->assertSame(['Vacaciones proporcionales no gozadas'], array_column($r['rubros'], 'concepto'));
    }

    public function test_costa_decimo_cuarto_starts_in_march(): void
    {
        $r = $this->calc()->calcular(new DateTimeImmutable('2020-01-01'), new DateTimeImmutable('2026-03-31'), 600, 'renuncia', 'costa');
        $this->assertEqualsWithDelta(482 * 31 / 360, $this->rubro($r, 'Décimo cuarto'), 0.01);
    }

    public function test_missing_year_uses_last_sbu_and_flags_it(): void
    {
        $r = $this->calc()->calcular(new DateTimeImmutable('2026-01-01'), new DateTimeImmutable('2027-02-01'), 600, 'renuncia', 'sierra');
        $this->assertTrue($r['sbu_estimado']);
        $this->assertSame(2026, $r['sbu_anio']);
    }

    public function test_rejects_invalid_input(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calc()->calcular(new DateTimeImmutable('2026-05-01'), new DateTimeImmutable('2026-04-01'), 600, 'renuncia', 'sierra');
    }
}
