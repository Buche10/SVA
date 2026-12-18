<?php

namespace Tests\Unit;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class BrandTokensTest extends TestCase
{
    public function test_firm_views_do_not_use_legacy_tokens_or_large_radii(): void
    {
        $forbidden = ['sv-gold', 'sv-cream', 'rounded-xl', 'rounded-2xl'];

        foreach ($this->allFirmViews() as $path => $content) {
            foreach ($forbidden as $token) {
                $this->assertStringNotContainsString($token, $content, "Token prohibido '{$token}' en {$path}");
            }

            if (preg_match_all('/class="([^"]*)"/', $content, $matches)) {
                foreach ($matches[1] as $classAttr) {
                    $hasBronceBg = preg_match('/\bbg-sv-bronce\b/', $classAttr) === 1;
                    $hasWhiteText = preg_match('/\btext-white\b/', $classAttr) === 1;
                    $this->assertFalse(
                        $hasBronceBg && $hasWhiteText,
                        "Contraste prohibido (bg-sv-bronce + text-white) en {$path}: {$classAttr}"
                    );
                }
            }
        }
    }

    public function test_light_background_partials_do_not_use_text_sv_bronce_without_texto_suffix(): void
    {
        $lightPartials = ['header', 'clients', 'differentiators', 'areas', 'team', 'cta', 'tools', 'ualdo', 'faq'];

        foreach ($lightPartials as $name) {
            $path = resource_path("views/firm/partials/{$name}.blade.php");
            $content = file_get_contents($path);

            $this->assertDoesNotMatchRegularExpression(
                '/text-sv-bronce(?!-texto)/',
                $content,
                "Uso prohibido de text-sv-bronce sobre fondo claro en {$name}.blade.php"
            );
        }
    }

    public function test_app_css_defines_editorial_classes(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        foreach (['.display-xl', '.panel-textura', '.texto-contorno'] as $class) {
            $this->assertStringContainsString($class, $css);
        }
    }

    /**
     * @return array<string, string>
     */
    private function allFirmViews(): array
    {
        $views = [
            resource_path('views/layouts/firm.blade.php') => file_get_contents(resource_path('views/layouts/firm.blade.php')),
        ];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(resource_path('views/firm'))
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $views[$file->getPathname()] = file_get_contents($file->getPathname());
            }
        }

        return $views;
    }
}
