<?php

namespace App\Http\Controllers;

use App\Models\Formulario;
use App\Models\FormularioInvitacion;
use App\Support\DefinicionFormulario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

final class GestionFormulariosController
{
    public function inicio(): Response
    {
        return $this->lista();
    }

    public function crear(Request $request): Response
    {
        $archivo = $request->file('archivo');
        if ($archivo === null || is_array($archivo) || ! $archivo->isValid() || $archivo->getSize() > 512 * 1024) {
            return $this->lista('Elija el archivo del formulario (.json, hasta 512 KB).');
        }

        try {
            $definicion = DefinicionFormulario::desdeJson($archivo->getContent());
        } catch (InvalidArgumentException $e) {
            return $this->lista($e->getMessage());
        }

        $formulario = Formulario::create(['definicion' => $definicion->datos]);

        return redirect()->route('gestion.formulario', $formulario, 303);
    }

    public function formulario(Formulario $formulario): Response
    {
        return response()->view('privado.gestion-formulario', [
            'formulario' => $formulario,
            'def' => $formulario->definicion,
            'invitaciones' => $formulario->invitaciones,
        ]);
    }

    public function invitar(Request $request, Formulario $formulario): Response
    {
        $etiqueta = $request->input('etiqueta');
        abort_unless(is_string($etiqueta) && $etiqueta !== '' && mb_strlen($etiqueta) <= 120, 422);
        FormularioInvitacion::crearPara($formulario, $etiqueta);

        return redirect()->route('gestion.formulario', $formulario, 303);
    }

    public function cambiar(Request $request, FormularioInvitacion $invitacion): Response
    {
        match ($request->input('accion')) {
            'anular' => $invitacion->anulado_at = now(),
            'activar' => $invitacion->anulado_at = null,
            'reabrir' => $invitacion->enviado_at = null,
            default => abort(422),
        };
        $invitacion->save();

        return redirect()->route('gestion.formulario', $invitacion->formulario_id, 303);
    }

    public function respuestas(FormularioInvitacion $invitacion): Response
    {
        return response()->view('privado.gestion-respuestas', [
            'invitacion' => $invitacion,
            'def' => $invitacion->formulario->definicion,
            'respuestas' => $invitacion->respuestas ?? [],
        ]);
    }

    /** CSV con una fila por enlace que tenga respuestas; «;» y BOM para que Excel en español lo abra bien. */
    public function csv(Formulario $formulario): Response
    {
        $preguntas = DefinicionFormulario::desdeArray($formulario->definicion)->preguntas();
        $salida = fopen('php://temp', 'r+');
        fwrite($salida, "\xEF\xBB\xBF");
        $fila = fn (array $celdas) => fputcsv($salida, array_map($this->celda(...), $celdas), ';', '"', '');

        $fila(['Enlace', 'Estado', 'Último guardado', ...array_column($preguntas, 'texto')]);
        foreach ($formulario->invitaciones as $i) {
            if ($i->guardado_at === null) {
                continue;
            }
            $fila([
                $i->etiqueta,
                $i->estado(),
                $i->guardado_at->timezone('America/Guayaquil')->format('Y-m-d H:i'),
                ...array_map(fn (array $p) => implode(' | ', DefinicionFormulario::legible($p, $i->respuestas[$p['id']] ?? null)), $preguntas),
            ]);
        }
        rewind($salida);

        return response(stream_get_contents($salida), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="respuestas-formulario-'.$formulario->id.'.csv"',
        ]);
    }

    public function eliminar(Request $request, Formulario $formulario): Response
    {
        abort_unless($request->input('confirmar') === 'ELIMINAR', 422);
        $formulario->delete();

        return redirect()->route('gestion.inicio', [], 303);
    }

    /** Evita que Excel interprete una respuesta como fórmula. */
    private function celda(string $texto): string
    {
        return preg_match('/^[=+\-@\t\r]/', $texto) ? "'".$texto : $texto;
    }

    private function lista(?string $error = null): Response
    {
        $problema = null;
        $formularios = collect();
        if (! config('app.key')) {
            $problema = 'El servidor no tiene APP_KEY: sin esa clave no se pueden cifrar las respuestas.';
        } else {
            try {
                $formularios = Formulario::withCount([
                    'invitaciones',
                    'invitaciones as enviados_count' => fn ($q) => $q->whereNotNull('enviado_at'),
                ])->latest('id')->get();
            } catch (QueryException $e) {
                report($e);
                $problema = 'No se pudo leer la base de datos. Revise la conexión y que las migraciones se hayan ejecutado.';
            }
        }

        return response()->view('privado.gestion', compact('formularios', 'problema', 'error'), $error ? 422 : 200);
    }
}
