<?php

namespace App\Support;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Formatea fechas ISO (AAAA-MM-DD) al español sin depender de la configuración
 * regional ni de la zona horaria del servidor.
 */
final class SpanishDate
{
    private const MONTHS = [
        1 => 'enero',
        2 => 'febrero',
        3 => 'marzo',
        4 => 'abril',
        5 => 'mayo',
        6 => 'junio',
        7 => 'julio',
        8 => 'agosto',
        9 => 'septiembre',
        10 => 'octubre',
        11 => 'noviembre',
        12 => 'diciembre',
    ];

    public static function long(string $iso): string
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $iso)) {
            throw new InvalidArgumentException("Fecha ISO inválida: {$iso}");
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $iso);
        if ($parsed === false || $parsed->format('Y-m-d') !== $iso) {
            throw new InvalidArgumentException("Fecha de calendario inexistente: {$iso}");
        }

        [$year, $month, $day] = explode('-', $iso);
        $monthName = self::MONTHS[(int) $month];

        return sprintf('%d de %s de %s', (int) $day, $monthName, $year);
    }
}
