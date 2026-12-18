<?php

namespace Tests\Unit;

use App\Support\IndexNow;
use InvalidArgumentException;
use Tests\TestCase;

class IndexNowTest extends TestCase
{
    public function test_extracts_unique_urls_preserving_order(): void
    {
        $xml = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc>https://svaconsultores.com/</loc></url>
  <url><loc>https://svaconsultores.com/privacidad</loc></url>
  <url><loc>https://svaconsultores.com/</loc></url>
</urlset>
XML;

        $this->assertSame([
            'https://svaconsultores.com/',
            'https://svaconsultores.com/privacidad',
        ], IndexNow::urlsFromSitemap($xml));
    }

    public function test_returns_empty_array_when_sitemap_has_no_loc(): void
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>';

        $this->assertSame([], IndexNow::urlsFromSitemap($xml));
    }

    public function test_throws_on_invalid_xml(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IndexNow::urlsFromSitemap('<urlset><broken>');
    }

    public function test_builds_valid_payload(): void
    {
        $payload = IndexNow::payload(
            ['https://svaconsultores.com/'],
            'https://svaconsultores.com'
        );

        $this->assertSame('svaconsultores.com', $payload['host']);
        $this->assertSame(IndexNow::KEY, $payload['key']);
        $this->assertSame('https://svaconsultores.com/'.IndexNow::KEY.'.txt', $payload['keyLocation']);
        $this->assertSame(['https://svaconsultores.com/'], $payload['urlList']);
    }

    public function test_rejects_empty_url_list(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IndexNow::payload([], 'https://svaconsultores.com');
    }

    public function test_rejects_url_from_different_domain(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IndexNow::payload(['https://otro-sitio.com/'], 'https://svaconsultores.com');
    }

    public function test_key_format_and_public_verification_file(): void
    {
        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', IndexNow::KEY);

        $keyFile = public_path(IndexNow::KEY.'.txt');
        $this->assertFileExists($keyFile);
        $this->assertSame(IndexNow::KEY, file_get_contents($keyFile));
    }
}
