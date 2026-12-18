<?php

namespace Tests\Unit;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class DomainReferencesTest extends TestCase
{
    public function test_no_references_to_old_domain_remain_in_code_or_public_files(): void
    {
        $roots = ['app', 'config', 'resources', 'routes', 'tests'];
        foreach ($roots as $root) {
            $this->assertNoOldDomainInDirectory(base_path($root));
        }

        $allowedPublicExtensions = ['txt', 'php', 'xml', 'svg'];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(public_path()));
        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            if (in_array(strtolower($file->getExtension()), $allowedPublicExtensions, true)) {
                $this->assertStringNotContainsString(
                    'legal.ualdocorp.com',
                    file_get_contents($file->getPathname()),
                    "Referencia antigua encontrada en {$file->getPathname()}"
                );
            }
        }
    }

    private function assertNoOldDomainInDirectory(string $directory): void
    {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

        foreach ($iterator as $file) {
            if (! $file->isFile() || $file->getPathname() === __FILE__) {
                continue;
            }
            $this->assertStringNotContainsString(
                'legal.ualdocorp.com',
                file_get_contents($file->getPathname()),
                "Referencia antigua encontrada en {$file->getPathname()}"
            );
        }
    }
}
