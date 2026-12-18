<?php

namespace Tests\Feature;

use App\Support\CloudflareIps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\IpUtils;
use Tests\TestCase;

class TrustedProxiesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/_test/ip', fn (Request $request) => response()->json([
            'ip' => $request->ip(),
            'secure' => $request->isSecure(),
            'host' => $request->getHost(),
            'root' => url('/'),
        ]));
    }

    public function test_returns_visitor_ip_behind_traefik_and_cloudflare(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '203.0.113.7, 172.64.10.1',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '203.0.113.7',
            'secure' => true,
            'host' => 'svaconsultores.com',
            'root' => 'https://svaconsultores.com',
        ]);
    }

    public function test_ignores_spoofed_leftmost_forwarded_ip_when_direct_visitor_is_not_cloudflare(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '198.51.100.9, 203.0.113.7',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '203.0.113.7',
            'secure' => true,
            'host' => 'svaconsultores.com',
        ]);
    }

    public function test_ignores_forwarded_header_when_remote_addr_is_not_a_trusted_proxy(): void
    {
        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '8.8.8.8',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.7',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '8.8.8.8',
            'secure' => false,
        ]);
    }

    public function test_cloudflare_ranges_are_non_empty_and_valid_cidrs(): void
    {
        $this->assertNotEmpty(CloudflareIps::RANGES);

        foreach (CloudflareIps::RANGES as $cidr) {
            [$ip] = explode('/', $cidr, 2);
            $this->assertTrue(IpUtils::checkIp($ip, $cidr), "CIDR inválido: {$cidr}");
        }
    }

    public function test_returns_visitor_ip_from_cf_connecting_ip_when_traefik_rewrites_xff(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '203.0.113.7',
            'secure' => true,
            'host' => 'svaconsultores.com',
            'root' => 'https://svaconsultores.com',
        ]);
    }

    public function test_returns_visitor_ip_when_traefik_preserves_xff_and_cf_connecting_ip_matches(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '203.0.113.7, 172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '203.0.113.7',
            'secure' => true,
            'host' => 'svaconsultores.com',
            'root' => 'https://svaconsultores.com',
        ]);
    }

    public function test_ignores_spoofed_cf_connecting_ip_on_direct_request_through_traefik(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '198.51.100.20',
            'HTTP_CF_CONNECTING_IP' => '1.2.3.4',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '198.51.100.20',
            'secure' => true,
            'host' => 'svaconsultores.com',
        ]);
    }

    public function test_ignores_invalid_cf_connecting_ip_from_cloudflare_without_error(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => 'no-es-ip',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '172.64.10.1',
            'secure' => true,
            'host' => 'svaconsultores.com',
        ]);
    }

    public function test_returns_ipv6_visitor_ip_from_cf_connecting_ip(): void
    {
        $response = $this->withServerVariables($this->traefikHeaders([
            'HTTP_X_FORWARDED_FOR' => '2606:4700::1',
            'HTTP_CF_CONNECTING_IP' => '2001:db8::7',
        ]))->get('/_test/ip');

        $response->assertOk()->assertJson([
            'ip' => '2001:db8::7',
            'secure' => true,
            'host' => 'svaconsultores.com',
            'root' => 'https://svaconsultores.com',
        ]);
    }

    private function traefikHeaders(array $overrides = []): array
    {
        return array_merge([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'svaconsultores.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ], $overrides);
    }
}
