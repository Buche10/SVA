<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Preguntas de un formulario privado y reglas para leer sus respuestas.
 *
 * Formato: {titulo, intro, secciones: [{titulo, intro, preguntas: [{id, tipo, texto,
 * ayuda, obligatoria, opciones, otros}]}]}, con tipo «texto», «varias» o «una».
 *
 * Una respuesta de texto es una cadena; una de opciones es {opciones: [índices], otros: texto|null}.
 */
final class DefinicionFormulario
{
    public const MAX_TEXTO = 10000;

    public const MAX_OTROS = 500;

    private function __construct(public readonly array $datos) {}

    public static function desdeJson(string $json): self
    {
        $datos = json_decode($json, true);
        if (! is_array($datos)) {
            throw new InvalidArgumentException('El archivo no es un JSON válido.');
        }

        return self::desdeArray($datos);
    }

    public static function desdeArray(array $datos): self
    {
        $secciones = [];
        $ids = [];
        foreach (self::lista($datos, 'secciones') as $seccion) {
            $preguntas = [];
            foreach (self::lista($seccion, 'preguntas') as $p) {
                $id = $p['id'] ?? null;
                if (! is_string($id) || ! preg_match('/^[a-z][a-z0-9_]{0,39}$/', $id) || isset($ids[$id])) {
                    throw new InvalidArgumentException('Hay una pregunta con un identificador inválido o repetido.');
                }
                $ids[$id] = true;

                $tipo = $p['tipo'] ?? null;
                if (! in_array($tipo, ['texto', 'varias', 'una'], true)) {
                    throw new InvalidArgumentException("La pregunta {$id} tiene un tipo desconocido.");
                }

                $opciones = [];
                if ($tipo !== 'texto') {
                    $opciones = array_values(array_filter((array) ($p['opciones'] ?? []), fn ($o) => is_string($o) && $o !== ''));
                    if ($opciones === []) {
                        throw new InvalidArgumentException("La pregunta {$id} no tiene opciones.");
                    }
                }

                $preguntas[] = [
                    'id' => $id,
                    'tipo' => $tipo,
                    'texto' => self::texto($p, 'texto', true),
                    'ayuda' => self::texto($p, 'ayuda'),
                    'obligatoria' => ($p['obligatoria'] ?? true) === true,
                    'opciones' => $opciones,
                    'otros' => $tipo !== 'texto' && ($p['otros'] ?? false) === true,
                ];
            }
            $secciones[] = [
                'titulo' => self::texto($seccion, 'titulo', true),
                'intro' => self::texto($seccion, 'intro'),
                'preguntas' => $preguntas,
            ];
        }

        return new self([
            'titulo' => self::texto($datos, 'titulo', true),
            'intro' => self::texto($datos, 'intro'),
            'secciones' => $secciones,
        ]);
    }

    /** @return list<array<string, mixed>> */
    public function preguntas(): array
    {
        return array_merge(...array_column($this->datos['secciones'], 'preguntas'));
    }

    /** Conserva solo valores válidos: lo que no pertenece al formulario se descarta. */
    public function limpiar(array $entrada): array
    {
        $respuestas = [];
        foreach ($this->preguntas() as $p) {
            $valor = $entrada[$p['id']] ?? null;

            if ($p['tipo'] === 'texto') {
                $texto = self::recortar($valor, self::MAX_TEXTO);
                if ($texto !== '') {
                    $respuestas[$p['id']] = $texto;
                }

                continue;
            }

            $marcadas = array_filter(is_array($valor) ? (array) ($valor['opciones'] ?? []) : [], 'is_string');
            $opciones = array_values(array_filter(
                array_keys($p['opciones']),
                fn (int $i) => in_array((string) $i, $marcadas, true)
            ));
            $otros = null;
            if ($p['otros']) {
                $texto = self::recortar(is_array($valor) ? ($valor['otros'] ?? null) : null, self::MAX_OTROS);
                $marcado = in_array('otros', $marcadas, true);
                // En «varias», escribir el texto equivale a marcar la casilla.
                if ($marcado || ($p['tipo'] === 'varias' && $texto !== '')) {
                    $otros = $texto;
                }
            }
            if ($p['tipo'] === 'una') {
                $opciones = $otros !== null ? [] : array_slice($opciones, 0, 1);
            }
            if ($opciones !== [] || $otros !== null) {
                $respuestas[$p['id']] = ['opciones' => $opciones, 'otros' => $otros];
            }
        }

        return $respuestas;
    }

    /** @return array<string, string> Mensaje por identificador de pregunta. */
    public function errores(array $respuestas): array
    {
        $errores = [];
        foreach ($this->preguntas() as $p) {
            $r = $respuestas[$p['id']] ?? null;
            if ($r === null && $p['obligatoria']) {
                $errores[$p['id']] = $p['tipo'] === 'texto' ? 'Falta responder esta pregunta.' : 'Falta elegir una opción.';
            } elseif (is_array($r) && $r['otros'] === '') {
                $errores[$p['id']] = 'Marcó «Otros»: escriba cuál.';
            }
        }

        return $errores;
    }

    /** Textos que superan el límite: se avisa en lugar de cortarlos en silencio. */
    public function excedidos(array $entrada): array
    {
        $errores = [];
        foreach ($this->preguntas() as $p) {
            $valor = $entrada[$p['id']] ?? null;
            $max = $p['tipo'] === 'texto' ? self::MAX_TEXTO : self::MAX_OTROS;
            $texto = $p['tipo'] === 'texto' ? $valor : (is_array($valor) ? ($valor['otros'] ?? null) : null);
            if (is_string($texto) && mb_strlen(self::normalizar($texto)) > $max) {
                $errores[$p['id']] = "El texto supera los {$max} caracteres y se guardó recortado.";
            }
        }

        return $errores;
    }

    /** @return list<string> */
    public static function legible(array $pregunta, mixed $respuesta): array
    {
        if ($respuesta === null) {
            return [];
        }
        if (is_string($respuesta)) {
            return [$respuesta];
        }
        $textos = array_map(fn (int $i) => $pregunta['opciones'][$i] ?? '', $respuesta['opciones']);
        if ($respuesta['otros'] !== null) {
            $textos[] = 'Otros: '.$respuesta['otros'];
        }

        return $textos;
    }

    private static function normalizar(string $texto): string
    {
        return trim(str_replace("\r\n", "\n", $texto));
    }

    private static function recortar(mixed $valor, int $max): string
    {
        return is_string($valor) ? mb_substr(self::normalizar($valor), 0, $max) : '';
    }

    private static function lista(mixed $datos, string $campo): array
    {
        $lista = is_array($datos) ? ($datos[$campo] ?? null) : null;
        if (! is_array($lista) || $lista === [] || ! array_is_list($lista) || array_filter($lista, 'is_array') !== $lista) {
            throw new InvalidArgumentException("Falta la lista «{$campo}».");
        }

        return $lista;
    }

    private static function texto(array $datos, string $campo, bool $obligatorio = false): string
    {
        $texto = $datos[$campo] ?? '';
        if (! is_string($texto) || ($obligatorio && trim($texto) === '')) {
            throw new InvalidArgumentException("Falta el campo «{$campo}».");
        }

        return trim($texto);
    }
}
