<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Construye enlaces wa.me con mensaje inicial codificado para consulta jurídica.
 */
final class WhatsApp
{
    public static function link(?string $topic = null): string
    {
        $base = (string) config('firm.contact.whatsapp_url');

        if (! str_starts_with($base, 'https://wa.me/')) {
            throw new InvalidArgumentException("URL de WhatsApp inválida: {$base}");
        }

        $text = $topic !== null && trim($topic) !== ''
            ? 'Hola, quisiera una consulta sobre '.trim($topic).'.'
            : 'Hola, quisiera agendar una consulta con Santamaría Velasco & Asociados.';

        return rtrim($base, '/').'?text='.rawurlencode($text);
    }
}
