<?php

namespace Tests\Unit;

use Tests\TestCase;

class LogoTest extends TestCase
{
    public function test_provisional_svg_logo_uses_paths_and_is_under_2kb(): void
    {
        $path = public_path('branding/sv-logo.svg');
        $this->assertFileExists($path);

        $svg = file_get_contents($path);
        $this->assertStringNotContainsString('<text', $svg);
        $this->assertStringContainsString('<path', $svg);
        $this->assertStringContainsString('aria-label', $svg);
        $this->assertLessThan(2048, filesize($path));
    }
}
