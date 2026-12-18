<?php

namespace Tests\Unit;

use App\Support\WhatsApp;
use InvalidArgumentException;
use Tests\TestCase;

class WhatsAppTest extends TestCase
{
    public function test_link_without_topic_uses_default_greeting(): void
    {
        $link = WhatsApp::link();

        $this->assertStringStartsWith('https://wa.me/593984668399?text=', $link);
        $query = parse_url($link, PHP_URL_QUERY);
        $this->assertSame(
            'Hola, quisiera agendar una consulta con Santamaría Velasco & Asociados.',
            rawurldecode(substr((string) $query, 5))
        );
    }

    public function test_link_with_topic_encodes_special_characters(): void
    {
        $link = WhatsApp::link('Derecho Laboral & Protección');

        $this->assertStringContainsString('%26', $link);
        $query = parse_url($link, PHP_URL_QUERY);
        $this->assertSame(
            'Hola, quisiera una consulta sobre Derecho Laboral & Protección.',
            rawurldecode(substr((string) $query, 5))
        );
    }

    public function test_throws_exception_when_whatsapp_url_is_not_wa_me(): void
    {
        config(['firm.contact.whatsapp_url' => 'https://example.com/chat']);

        $this->expectException(InvalidArgumentException::class);
        WhatsApp::link();
    }
}
