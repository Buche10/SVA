<?php

namespace App\Console\Commands;

use App\Support\IndexNow;
use App\Support\Sitemap;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Envía las URLs del sitemap a IndexNow tras un despliegue en producción.
 */
class IndexNowPing extends Command
{
    protected $signature = 'indexnow:ping';

    protected $description = 'Notifica a IndexNow las URLs del sitemap tras un despliegue';

    public function handle(): int
    {
        $site = rtrim((string) config('app.url'), '/');

        if (! str_starts_with($site, 'https://') || str_contains($site, 'localhost') || str_contains($site, '127.0.0.1')) {
            $this->error('APP_URL no es el dominio público; no se avisa a IndexNow');

            return self::FAILURE;
        }

        $urls = IndexNow::urlsFromSitemap(Sitemap::xml());
        $payload = IndexNow::payload($urls, $site);

        try {
            $response = Http::timeout(15)
                ->asJson()
                ->post('https://api.indexnow.org/indexnow', $payload);
        } catch (ConnectionException) {
            $this->error('Error de conexión con IndexNow. El despliegue ya se hizo; solo falló el aviso a IndexNow');

            return self::FAILURE;
        }

        if (in_array($response->status(), [200, 202], true)) {
            $this->info('IndexNow: '.count($urls).' URL enviadas');

            return self::SUCCESS;
        }

        $this->error("IndexNow respondió HTTP {$response->status()}. El despliegue ya se hizo; solo falló el aviso a IndexNow");

        return self::FAILURE;
    }
}
