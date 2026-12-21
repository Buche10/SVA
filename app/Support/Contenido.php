<?php

namespace App\Support;

use DateTimeImmutable;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Contenido editorial de la firma (páginas de área completas, Observatorio LOPDP,
 * glosario, planes de iguala, cifras y casos).
 *
 * Cada pieza tiene un estado: 'borrador' o 'publicado'. Los borradores solo se
 * muestran cuando config('contenido.mostrar_borradores') es true (por defecto,
 * fuera de producción), para que la firma los revise antes de publicarlos.
 */
final class Contenido
{
    public function mostrarBorradores(): bool
    {
        return (bool) config('contenido.mostrar_borradores');
    }

    public function visible(array $item): bool
    {
        $estado = $item['estado'] ?? 'borrador';
        if (! in_array($estado, ['borrador', 'publicado'], true)) {
            throw new InvalidArgumentException("Estado de contenido no válido: {$estado}");
        }

        return $estado === 'publicado' || $this->mostrarBorradores();
    }

    public function esBorrador(array $item): bool
    {
        return ($item['estado'] ?? 'borrador') !== 'publicado';
    }

    /** Desarrollo completo de una página de área, o null si no hay o no es visible. */
    public function area(string $urlSlug): ?array
    {
        $meta = config("contenido.areas.{$urlSlug}");
        if (! is_array($meta) || ! $this->visible($meta)) {
            return null;
        }

        return $meta + [
            'slug' => $urlSlug,
            'html' => $this->markdown("areas/{$urlSlug}.md"),
            'palabras' => $this->palabras("areas/{$urlSlug}.md"),
            'borrador' => $this->esBorrador($meta),
            'faqs' => $meta['faqs'] ?? [],
        ];
    }

    /** @return list<array> Guías visibles, de la más reciente a la más antigua. */
    public function guias(): array
    {
        $guias = [];
        foreach (config('contenido.observatorio', []) as $slug => $meta) {
            if ($this->visible($meta)) {
                $guias[] = $meta + ['slug' => $slug, 'borrador' => $this->esBorrador($meta)];
            }
        }

        usort($guias, fn (array $a, array $b) => strcmp($b['fecha'], $a['fecha']));

        return $guias;
    }

    public function guia(string $slug): ?array
    {
        $meta = config("contenido.observatorio.{$slug}");
        if (! is_array($meta) || ! $this->visible($meta)) {
            return null;
        }

        return $meta + [
            'slug' => $slug,
            'html' => $this->markdown("observatorio/{$slug}.md"),
            'palabras' => $this->palabras("observatorio/{$slug}.md"),
            'borrador' => $this->esBorrador($meta),
        ];
    }

    /** @return list<array> Términos visibles en orden alfabético. */
    public function glosario(): array
    {
        $terminos = [];
        foreach (config('contenido.glosario', []) as $slug => $meta) {
            if ($this->visible($meta)) {
                $terminos[] = $meta + ['slug' => $slug, 'borrador' => $this->esBorrador($meta)];
            }
        }

        usort($terminos, fn (array $a, array $b) => strcmp(
            Str::ascii(mb_strtolower($a['termino'])),
            Str::ascii(mb_strtolower($b['termino']))
        ));

        return $terminos;
    }

    public function termino(string $slug): ?array
    {
        $meta = config("contenido.glosario.{$slug}");
        if (! is_array($meta) || ! $this->visible($meta)) {
            return null;
        }

        return $meta + [
            'slug' => $slug,
            'html' => Str::markdown($meta['definicion'], ['html_input' => 'escape', 'allow_unsafe_links' => false]),
            'borrador' => $this->esBorrador($meta),
        ];
    }

    /** @return list<array> */
    public function planes(): array
    {
        return $this->lista('planes');
    }

    /** Cifras con valor confirmado: las que tienen valor null no se muestran. */
    public function cifras(): array
    {
        return array_values(array_filter(
            $this->lista('cifras'),
            fn (array $c) => $c['valor'] !== null && $c['valor'] !== ''
        ));
    }

    /** @return list<array> */
    public function casos(): array
    {
        return $this->lista('casos');
    }

    public function hayBorradoresVisibles(): bool
    {
        return $this->mostrarBorradores();
    }

    /** @return list<array> */
    private function lista(string $clave): array
    {
        $items = [];
        foreach (config("contenido.{$clave}", []) as $item) {
            if ($this->visible($item)) {
                $items[] = $item + ['borrador' => $this->esBorrador($item)];
            }
        }

        return $items;
    }

    private function markdown(string $relativo): string
    {
        return Str::markdown($this->leer($relativo), [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
    }

    private function palabras(string $relativo): int
    {
        return str_word_count(Str::ascii(strip_tags(Str::markdown($this->leer($relativo)))));
    }

    private function leer(string $relativo): string
    {
        $ruta = resource_path('content/'.$relativo);
        if (! is_file($ruta)) {
            throw new InvalidArgumentException("No existe el archivo de contenido: {$relativo}");
        }

        return (string) file_get_contents($ruta);
    }

    public static function fechaValida(string $fecha): bool
    {
        return DateTimeImmutable::createFromFormat('!Y-m-d', $fecha) !== false;
    }
}
