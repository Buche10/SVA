<?php

namespace Tests\Unit;

use Tests\TestCase;

class LogoTest extends TestCase
{
    public function test_official_png_logos_exist_with_expected_dimensions(): void
    {
        $expected = [
            'branding/sv-logo-oficial.png' => [999, 813],
            'branding/sv-monograma.png' => [512, 512],
            'branding/favicon-64.png' => [64, 64],
        ];

        foreach ($expected as $relative => [$width, $height]) {
            $path = public_path($relative);
            $this->assertFileExists($path);
            [$actualW, $actualH] = getimagesize($path);
            $this->assertSame($width, $actualW, "Ancho inesperado para {$relative}");
            $this->assertSame($height, $actualH, "Alto inesperado para {$relative}");
        }

        $this->assertFileDoesNotExist(public_path('branding/sv-logo.svg'));
    }
}
