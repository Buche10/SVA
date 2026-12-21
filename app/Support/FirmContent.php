<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

/**
 * Fuente única validada del contenido institucional de la firma y su grafo JSON-LD.
 */
final class FirmContent
{
    private const AREAS_EN_REVISION = ['constitucional', 'administrativo'];

    private const KNOWS_ABOUT = [
        'Protección de datos personales (LOPDP)',
        'Delegado de Protección de Datos (DPO)',
        'Derecho de la economía digital',
        'Gobernanza y derecho de la inteligencia artificial',
        'Derecho empresarial y societario',
        'Registro de marcas y propiedad intelectual',
        'Sector financiero popular y solidario (SEPS)',
        'Derecho civil',
        'Derecho laboral',
    ];

    /** Lema único de la firma: el mismo en encabezado, JSON-LD y llms.txt. */
    public const SLOGAN = 'Soluciones legales y tecnológicas';

    public function all(): array
    {
        $firm = config('firm');
        if (! is_array($firm)) {
            throw new InvalidArgumentException('La configuración firm no está disponible.');
        }

        $this->validateRequiredKeys($firm);
        $this->validateSeo($firm['seo']);
        $this->validateUpdatedAt($firm['updated_at']);
        $this->validateSections($firm);

        // Las áreas en revisión quedan en la configuración, pero no se publican
        // (ni en la portada ni en el catálogo) hasta que tengan página propia.
        $firm['practice_areas'] = array_values(array_filter(
            $firm['practice_areas'],
            fn (array $area) => ! in_array($area['slug'], self::AREAS_EN_REVISION, true)
        ));

        // Clientes en borrador (sin logo o sin nombre confirmado) solo en vista previa.
        $firm['clients'] = array_values(array_filter(
            $firm['clients'],
            fn (array $client) => ($client['estado'] ?? 'publicado') === 'publicado' || config('contenido.mostrar_borradores')
        ));

        return $firm;
    }

    public function member(string $slug): ?array
    {
        foreach ($this->all()['team'] as $member) {
            if ($member['slug'] === $slug) {
                return $member;
            }
        }

        return null;
    }

    public function memberSchema(array $member): array
    {
        $firm = $this->all();
        $siteUrl = rtrim((string) config('app.url'), '/').'/';
        $memberUrl = $siteUrl.'equipo/'.$member['slug'];

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ProfilePage',
                    '@id' => $memberUrl.'#pagina',
                    'url' => $memberUrl,
                    'name' => $member['name'].' | '.$firm['seo']['site_name'],
                    'inLanguage' => 'es-EC',
                    'dateModified' => $firm['updated_at'],
                    'isPartOf' => ['@id' => $siteUrl.'#website'],
                    'mainEntity' => ['@id' => $memberUrl.'#persona'],
                ],
                $this->personNode($member, $siteUrl),
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $siteUrl],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Equipo', 'item' => $siteUrl.'#equipo'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $member['name'], 'item' => $memberUrl],
                    ],
                ],
            ],
        ];
    }

    /**
     * Esquema mínimo de una página sencilla del sitio (políticas, herramientas).
     */
    public function pageSchema(string $path, string $name, string $type = 'WebPage'): array
    {
        $firm = $this->all();
        $siteUrl = rtrim((string) config('app.url'), '/').'/';
        $url = $siteUrl.ltrim($path, '/');

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => $type,
                    '@id' => $url.'#pagina',
                    'url' => $url,
                    'name' => $name,
                    'inLanguage' => 'es-EC',
                    'dateModified' => $firm['updated_at'],
                    'isPartOf' => ['@id' => $siteUrl.'#website'],
                    'publisher' => ['@id' => $siteUrl.'#firma'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $siteUrl],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $name, 'item' => $url],
                    ],
                ],
            ],
        ];
    }

    public function area(string $urlSlug): ?array
    {
        $firm = $this->all();

        foreach ($firm['practice_areas'] as $area) {
            if (($area['url_slug'] ?? null) === $urlSlug) {
                return $area;
            }
        }

        return null;
    }

    public function schema(): array
    {
        $firm = $this->all();
        $siteUrl = rtrim((string) config('app.url'), '/').'/';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $this->legalServiceNode($firm, $siteUrl),
                $this->webSiteNode($firm, $siteUrl),
                $this->faqPageNode($firm['faqs'], $siteUrl, $siteUrl.'#faq', $firm['updated_at']),
            ],
        ];
    }

    public function areaSchema(array $area, ?array $detalle = null): array
    {
        $firm = $this->all();
        $siteUrl = rtrim((string) config('app.url'), '/').'/';
        $areaUrl = $siteUrl.'areas/'.$area['url_slug'];

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Service',
                    '@id' => $areaUrl.'#service',
                    'name' => $area['h1'],
                    'serviceType' => $area['title'],
                    'description' => $area['seo_description'],
                    'url' => $areaUrl,
                    'provider' => ['@id' => $siteUrl.'#firma'],
                    'areaServed' => ['@type' => 'Country', 'name' => 'Ecuador'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $siteUrl],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Áreas', 'item' => $siteUrl.'#areas'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $area['title'], 'item' => $areaUrl],
                    ],
                ],
                $this->faqPageNode([...$area['faqs'], ...($detalle['faqs'] ?? [])], $areaUrl, $areaUrl.'#faq', $firm['updated_at']),
                ...($detalle ? [$this->articleNode($firm, $siteUrl, $areaUrl, $area['h1'], $area['seo_description'], $detalle['autor'], $detalle['fecha'], $detalle['palabras'], ['@id' => $areaUrl.'#service'])] : []),
            ],
        ];
    }

    /**
     * Nodo Article con autor identificable (socio de la firma) y fechas.
     */
    public function articleNode(array $firm, string $siteUrl, string $url, string $headline, string $description, string $autorSlug, string $fecha, int $palabras, ?array $about = null): array
    {
        $autor = collect($firm['team'])->firstWhere('slug', $autorSlug);
        if ($autor === null) {
            throw new InvalidArgumentException("Autor desconocido: {$autorSlug}");
        }

        $node = [
            '@type' => 'Article',
            '@id' => $url.'#articulo',
            'headline' => $headline,
            'description' => $description,
            'url' => $url,
            'mainEntityOfPage' => $url,
            'inLanguage' => 'es-EC',
            'datePublished' => $fecha,
            'dateModified' => max($fecha, $firm['updated_at']),
            'wordCount' => $palabras,
            'author' => [
                '@type' => 'Person',
                '@id' => $siteUrl.'equipo/'.$autor['slug'].'#persona',
                'name' => $autor['name'],
                'url' => $siteUrl.'equipo/'.$autor['slug'],
            ],
            'publisher' => ['@id' => $siteUrl.'#firma'],
            'image' => $siteUrl.'branding/og-image.jpg',
        ];

        if ($about !== null) {
            $node['about'] = $about;
        }

        return $node;
    }

    private function validateRequiredKeys(array $firm): void
    {
        $required = [
            'updated_at',
            'seo',
            'practice_areas',
            'software',
            'clients',
            'advisory',
            'team',
            'contact',
            'faqs',
        ];

        foreach ($required as $key) {
            if (! array_key_exists($key, $firm)) {
                throw new InvalidArgumentException("Falta la clave requerida: {$key}");
            }
        }
    }

    private function validateSeo(mixed $seo): void
    {
        if (! is_array($seo)) {
            throw new InvalidArgumentException('La clave seo debe ser un arreglo.');
        }

        $this->requireNonEmptyString($seo['site_name'] ?? null, 'seo.site_name');
        $title = $this->requireNonEmptyString($seo['title'] ?? null, 'seo.title');
        $description = $this->requireNonEmptyString($seo['description'] ?? null, 'seo.description');

        if (mb_strlen($title) > 65) {
            throw new InvalidArgumentException('seo.title no puede superar 65 caracteres.');
        }

        if (mb_strlen($description) > 160) {
            throw new InvalidArgumentException('seo.description no puede superar 160 caracteres.');
        }
    }

    private function validateUpdatedAt(mixed $updatedAt): void
    {
        $iso = $this->requireNonEmptyString($updatedAt, 'updated_at');

        SpanishDate::long($iso);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $iso, new DateTimeZone('UTC'));
        $today = new DateTimeImmutable('today', new DateTimeZone('UTC'));

        if ($date > $today) {
            throw new InvalidArgumentException("updated_at no puede ser una fecha futura: {$iso}");
        }
    }

    private function validateSections(array $firm): void
    {
        $this->validatePracticeAreas($firm['practice_areas']);
        $this->validateSoftware($firm['software']);
        $this->validateClients($firm['clients']);
        $this->validateItemGroup($firm['advisory'], ['slug', 'eyebrow', 'title'], 'items', 'advisory');
        $this->validateItemGroup($firm['team'], ['slug', 'name', 'role', 'bio', 'photo', 'initials'], 'creds', 'team');
        $this->validateTeamLinks($firm['team']);
        $this->validateSimpleList($firm['faqs'], ['q', 'a'], 'faqs');
        $this->validateContact($firm['contact']);
    }

    private function validatePracticeAreas(mixed $areas): void
    {
        if (! is_array($areas) || $areas === []) {
            throw new InvalidArgumentException('practice_areas debe ser un arreglo no vacío.');
        }

        $seenUrlSlugs = [];
        foreach ($areas as $index => $entry) {
            if (! is_array($entry)) {
                throw new InvalidArgumentException("practice_areas[{$index}] debe ser un arreglo.");
            }
            foreach (['slug', 'icon', 'title', 'summary'] as $field) {
                $this->requireNonEmptyString($entry[$field] ?? null, "practice_areas[{$index}].{$field}");
            }
            $inRevision = in_array($entry['slug'], self::AREAS_EN_REVISION, true);
            $this->validateStringList($entry['items'] ?? null, "practice_areas[{$index}].items", $inRevision);

            if (! $inRevision) {
                $urlSlug = $this->validatePublishedArea($entry, $index);
                if (in_array($urlSlug, $seenUrlSlugs, true)) {
                    throw new InvalidArgumentException("url_slug duplicado: {$urlSlug}");
                }
                $seenUrlSlugs[] = $urlSlug;
            }
        }
    }

    private function validatePublishedArea(array $entry, int $index): string
    {
        $urlSlug = $this->requireNonEmptyString($entry['url_slug'] ?? null, "practice_areas[{$index}].url_slug");
        if (! preg_match('/^[a-z0-9-]+$/', $urlSlug)) {
            throw new InvalidArgumentException("url_slug inválido: {$urlSlug}");
        }

        $seoTitle = $this->requireNonEmptyString($entry['seo_title'] ?? null, "practice_areas[{$index}].seo_title");
        if (mb_strlen($seoTitle) > 65) {
            throw new InvalidArgumentException("practice_areas[{$index}].seo_title no puede superar 65 caracteres.");
        }

        $seoDesc = $this->requireNonEmptyString($entry['seo_description'] ?? null, "practice_areas[{$index}].seo_description");
        if (mb_strlen($seoDesc) > 160) {
            throw new InvalidArgumentException("practice_areas[{$index}].seo_description no puede superar 160 caracteres.");
        }

        $this->requireNonEmptyString($entry['h1'] ?? null, "practice_areas[{$index}].h1");
        $this->requireNonEmptyString($entry['intro'] ?? null, "practice_areas[{$index}].intro");

        $faqs = $entry['faqs'] ?? null;
        if (! is_array($faqs) || count($faqs) !== 2) {
            throw new InvalidArgumentException("practice_areas[{$index}].faqs debe tener exactamente 2 preguntas.");
        }
        $this->validateSimpleList($faqs, ['q', 'a'], "practice_areas[{$index}].faqs");

        return $urlSlug;
    }

    private function validateSoftware(mixed $software): void
    {
        if (! is_array($software)) {
            throw new InvalidArgumentException('software debe ser un arreglo.');
        }

        foreach (['title', 'highlight', 'text', 'cta'] as $field) {
            $this->requireNonEmptyString($software[$field] ?? null, "software.{$field}");
        }

        $this->validateStringList($software['items'] ?? null, 'software.items', true);
    }

    private function validateClients(mixed $clients): void
    {
        if (! is_array($clients)) {
            throw new InvalidArgumentException('clients debe ser un arreglo.');
        }

        foreach ($clients as $index => $client) {
            if (! is_array($client)) {
                throw new InvalidArgumentException("clients[{$index}] debe ser un arreglo.");
            }
            $this->requireNonEmptyString($client['name'] ?? null, "clients[{$index}].name");
            if (($client['logo'] ?? null) === null) {
                continue;
            }
            $logo = $this->requireNonEmptyString($client['logo'], "clients[{$index}].logo");

            if (! str_starts_with($logo, '/branding/clients/') || str_contains($logo, '..')) {
                throw new InvalidArgumentException("clients[{$index}].logo debe iniciar con /branding/clients/.");
            }

            if (! is_file(public_path(ltrim($logo, '/')))) {
                throw new InvalidArgumentException("El logo del cliente no existe en public/: {$logo}");
            }
        }
    }

    private function validateTeamLinks(array $team): void
    {
        foreach ($team as $index => $member) {
            if (! preg_match('/^[a-z0-9-]+$/', $member['slug'])) {
                throw new InvalidArgumentException("team[{$index}].slug inválido: {$member['slug']}");
            }
            $linkedin = $member['linkedin'] ?? null;
            if ($linkedin !== null && $linkedin !== '' && ! str_starts_with($linkedin, 'https://www.linkedin.com/')) {
                throw new InvalidArgumentException("team[{$index}].linkedin debe ser un enlace https://www.linkedin.com/...");
            }
        }
    }

    private function validateContact(mixed $contact): void
    {
        if (! is_array($contact)) {
            throw new InvalidArgumentException('contact debe ser un arreglo.');
        }

        foreach (['city', 'coverage', 'whatsapp', 'whatsapp_url'] as $field) {
            $this->requireNonEmptyString($contact[$field] ?? null, "contact.{$field}");
        }

        $email = $contact['email'] ?? '';
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('contact.email no es un correo válido.');
        }

        $mapUrl = $contact['map_url'] ?? '';
        if ($mapUrl !== '' && ! str_starts_with($mapUrl, 'https://')) {
            throw new InvalidArgumentException('contact.map_url debe empezar por https://.');
        }
    }

    private function validateItemGroup(mixed $group, array $fields, string $listKey, string $name): void
    {
        if (! is_array($group) || $group === []) {
            throw new InvalidArgumentException("{$name} debe ser un arreglo no vacío.");
        }

        foreach ($group as $index => $entry) {
            if (! is_array($entry)) {
                throw new InvalidArgumentException("{$name}[{$index}] debe ser un arreglo.");
            }
            foreach ($fields as $field) {
                $this->requireNonEmptyString($entry[$field] ?? null, "{$name}[{$index}].{$field}");
            }
            $this->validateStringList($entry[$listKey] ?? null, "{$name}[{$index}].{$listKey}", false);
        }
    }

    private function validateStringList(mixed $list, string $path, bool $allowEmpty): void
    {
        if (! is_array($list) || (! $allowEmpty && $list === [])) {
            throw new InvalidArgumentException("{$path} debe ser un arreglo".($allowEmpty ? '.' : ' no vacío.'));
        }

        foreach ($list as $i => $text) {
            $this->requireNonEmptyString($text, "{$path}[{$i}]");
        }
    }

    private function validateSimpleList(mixed $list, array $fields, string $name): void
    {
        if (! is_array($list) || $list === []) {
            throw new InvalidArgumentException("{$name} debe ser un arreglo no vacío.");
        }

        foreach ($list as $index => $entry) {
            if (! is_array($entry)) {
                throw new InvalidArgumentException("{$name}[{$index}] debe ser un arreglo.");
            }
            foreach ($fields as $field) {
                $this->requireNonEmptyString($entry[$field] ?? null, "{$name}[{$index}].{$field}");
            }
        }
    }

    private function requireNonEmptyString(mixed $value, string $path): string
    {
        if (! is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException("El campo {$path} debe ser un texto no vacío.");
        }

        return $value;
    }

    private function legalServiceNode(array $firm, string $siteUrl): array
    {
        $node = [
            '@type' => 'LegalService',
            '@id' => $siteUrl.'#firma',
            'name' => $firm['seo']['site_name'],
            'alternateName' => 'Santamaría Velasco & Aso.',
            'description' => $firm['seo']['description'],
            'url' => $siteUrl,
            'image' => $siteUrl.'branding/og-image.jpg',
            'logo' => $siteUrl.'branding/sv-logo-oficial.png',
            'telephone' => $firm['contact']['whatsapp'],
            'slogan' => self::SLOGAN,
            'areaServed' => ['@type' => 'Country', 'name' => 'Ecuador'],
            'address' => $this->postalAddress($firm['contact']),
            'knowsAbout' => self::KNOWS_ABOUT,
            'founder' => array_map(fn (array $member) => $this->personNode($member, $siteUrl), $firm['team']),
            'hasOfferCatalog' => $this->offerCatalog($firm),
        ];

        // Datos de contacto opcionales: solo se publican cuando la firma los confirma en config/firm.php.
        $contact = $firm['contact'];
        if (! empty($contact['email'])) {
            $node['email'] = $contact['email'];
        }
        if (! empty($contact['map_url'])) {
            $node['hasMap'] = $contact['map_url'];
        }
        if (! empty($contact['opening_hours'])) {
            $node['openingHours'] = array_values($contact['opening_hours']);
        }
        if (! empty($contact['geo']['latitude']) && ! empty($contact['geo']['longitude'])) {
            $node['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $contact['geo']['latitude'],
                'longitude' => $contact['geo']['longitude'],
            ];
        }

        $sameAs = array_values(array_filter([
            ...($firm['seo']['same_as'] ?? []),
            $contact['map_url'] ?? '',
        ]));
        if ($sameAs !== []) {
            $node['sameAs'] = array_values(array_unique($sameAs));
        }

        return $node;
    }

    private function postalAddress(array $contact): array
    {
        $address = [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Ambato',
            'addressRegion' => 'Tungurahua',
            'addressCountry' => 'EC',
        ];

        if (! empty($contact['street_address'])) {
            $address = ['@type' => 'PostalAddress', 'streetAddress' => $contact['street_address']] + $address;
        }
        if (! empty($contact['postal_code'])) {
            $address['postalCode'] = $contact['postal_code'];
        }

        return $address;
    }

    private function personNode(array $member, string $siteUrl): array
    {
        $memberUrl = $siteUrl.'equipo/'.$member['slug'];
        $node = [
            '@type' => 'Person',
            '@id' => $memberUrl.'#persona',
            'name' => $member['name'],
            'jobTitle' => $member['role'],
            'url' => $memberUrl,
            'image' => $siteUrl.ltrim($member['photo'], '/'),
            'description' => $member['bio'],
            'knowsAbout' => array_values($member['focus'] ?? []),
            'worksFor' => ['@id' => $siteUrl.'#firma'],
        ];

        if (! empty($member['linkedin'])) {
            $node['sameAs'] = [$member['linkedin']];
        }

        return $node;
    }

    private function offerCatalog(array $firm): array
    {
        $offers = array_map(fn (array $area) => [
            '@type' => 'Offer',
            'itemOffered' => ['@type' => 'Service', 'name' => $area['title']],
        ], $firm['practice_areas']);

        $offers[] = [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => 'Desarrollo de software a medida con cumplimiento legal',
            ],
        ];

        return [
            '@type' => 'OfferCatalog',
            'name' => 'Áreas de práctica y servicios',
            'itemListElement' => $offers,
        ];
    }

    private function webSiteNode(array $firm, string $siteUrl): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => $siteUrl.'#website',
            'url' => $siteUrl,
            'name' => $firm['seo']['site_name'],
            'inLanguage' => 'es-EC',
            'publisher' => ['@id' => $siteUrl.'#firma'],
            'dateModified' => $firm['updated_at'],
        ];
    }

    private function faqPageNode(array $faqs, string $url, string $id, string $updatedAt): array
    {
        return [
            '@type' => 'FAQPage',
            '@id' => $id,
            'url' => $url,
            'dateModified' => $updatedAt,
            'mainEntity' => array_map(fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ], $faqs),
        ];
    }
}
