<?php

namespace App\Support;

use InvalidArgumentException;
use SimpleXMLElement;

/**
 * Funciones puras para extraer URLs del sitemap y construir el payload de IndexNow.
 */
final class IndexNow
{
    public const KEY = 'b034162988c2d3d564f4ea5f1d526329';

    /**
     * @return list<string>
     */
    public static function urlsFromSitemap(string $xml): array
    {
        if (trim($xml) === '' || stripos($xml, '<!ENTITY') !== false) {
            throw new InvalidArgumentException('XML de sitemap inválido.');
        }

        $previous = libxml_use_internal_errors(true);
        try {
            $document = new SimpleXMLElement($xml, LIBXML_NONET);
        } catch (\Throwable $e) {
            libxml_clear_errors();
            throw new InvalidArgumentException('XML de sitemap inválido: '.$e->getMessage(), 0, $e);
        } finally {
            libxml_use_internal_errors($previous);
        }

        $nodes = $document->xpath('//*[local-name()="loc"]');
        if ($nodes === false || $nodes === []) {
            return [];
        }

        $urls = [];
        foreach ($nodes as $node) {
            $url = trim((string) $node);
            if ($url !== '' && ! in_array($url, $urls, true)) {
                $urls[] = $url;
            }
        }

        return $urls;
    }

    /**
     * @param  list<string>  $urls
     */
    public static function payload(array $urls, string $site): array
    {
        if ($urls === []) {
            throw new InvalidArgumentException('La lista de URLs para IndexNow no puede estar vacía.');
        }

        $normalizedSite = rtrim($site, '/');
        $host = parse_url($normalizedSite, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            throw new InvalidArgumentException("El sitio no tiene un host válido: {$site}");
        }

        $prefix = $normalizedSite.'/';
        foreach ($urls as $url) {
            if (! is_string($url) || ! str_starts_with($url, $prefix)) {
                throw new InvalidArgumentException("La URL no pertenece al dominio {$normalizedSite}: {$url}");
            }
        }

        return [
            'host' => $host,
            'key' => self::KEY,
            'keyLocation' => $prefix.self::KEY.'.txt',
            'urlList' => array_values($urls),
        ];
    }
}
