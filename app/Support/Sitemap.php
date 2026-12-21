<?php

namespace App\Support;

/**
 * Genera el sitemap XML dinámico usando updated_at de config/firm.php como lastmod.
 */
final class Sitemap
{
    public static function xml(): string
    {
        $firm = app(FirmContent::class)->all();
        $siteUrl = rtrim((string) config('app.url'), '/').'/';
        $lastmod = htmlspecialchars($firm['updated_at'], ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $entries = [self::urlEntry($siteUrl, $lastmod, 'monthly', '1.0')];

        foreach ($firm['practice_areas'] as $area) {
            if (! empty($area['url_slug'])) {
                $entries[] = self::urlEntry($siteUrl.'areas/'.$area['url_slug'], $lastmod, 'monthly', '0.8');
            }
        }

        foreach ($firm['team'] as $member) {
            $entries[] = self::urlEntry($siteUrl.'equipo/'.$member['slug'], $lastmod, 'monthly', '0.6');
        }

        $entries[] = self::urlEntry($siteUrl.'calculadora-laboral', $lastmod, 'monthly', '0.7');
        $entries[] = self::urlEntry($siteUrl.'privacidad', $lastmod, 'yearly', '0.3');
        $entries[] = self::urlEntry($siteUrl.'cookies', $lastmod, 'yearly', '0.3');

        $contenido = app(Contenido::class);
        $guias = $contenido->guias();
        if ($guias !== []) {
            $entries[] = self::urlEntry($siteUrl.'observatorio', $lastmod, 'weekly', '0.7');
            foreach ($guias as $guia) {
                $entries[] = self::urlEntry($siteUrl.'observatorio/'.$guia['slug'], htmlspecialchars(max($guia['fecha'], $firm['updated_at']), ENT_XML1), 'monthly', '0.7');
            }
        }

        $terminos = $contenido->glosario();
        if ($terminos !== []) {
            $entries[] = self::urlEntry($siteUrl.'glosario', $lastmod, 'monthly', '0.5');
            foreach ($terminos as $termino) {
                $entries[] = self::urlEntry($siteUrl.'glosario/'.$termino['slug'], $lastmod, 'yearly', '0.4');
            }
        }

        $body = implode("\n", $entries);

        return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            ."<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            ."{$body}\n"
            ."</urlset>\n";
    }

    private static function urlEntry(string $loc, string $lastmod, string $changefreq, string $priority): string
    {
        $escapedLoc = htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return <<<XML
  <url>
    <loc>{$escapedLoc}</loc>
    <lastmod>{$lastmod}</lastmod>
    <changefreq>{$changefreq}</changefreq>
    <priority>{$priority}</priority>
  </url>
XML;
    }
}
