<?php

namespace App\Http\Controllers;

use App\Models\FormularioInvitacion;
use App\Support\DefinicionFormulario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final class FormularioController
{
    public function ver(Request $request, string $token): Response
    {
        $invitacion = $this->buscar($token);

        return $this->pagina($invitacion, $invitacion->respuestas ?? [], aviso: $request->query('guardado') ? 'guardado' : null);
    }

    public function guardar(Request $request, string $token): Response
    {
        return DB::transaction(function () use ($request, $token) {
            $invitacion = $this->buscar($token, bloquear: true);
            if ($invitacion->enviado_at !== null) {
                return redirect()->route('formulario', $token, 303);
            }

            $definicion = DefinicionFormulario::desdeArray($invitacion->formulario->definicion);
            $entrada = (array) $request->input('r', []);
            $respuestas = $definicion->limpiar($entrada);

            // Varias personas pueden compartir el enlace: no se pisa lo que otra guardó entretanto.
            if ((int) $request->input('version') !== $invitacion->version) {
                return $this->pagina($invitacion, $respuestas, aviso: 'conflicto', estado: 409);
            }

            $enviar = $request->input('accion') === 'enviar';
            $errores = $definicion->excedidos($entrada) + ($enviar ? $definicion->errores($respuestas) : []);

            // Aunque falten respuestas, lo escrito queda guardado como borrador.
            $invitacion->respuestas = $respuestas;
            $invitacion->version++;
            $invitacion->guardado_at = now();
            if ($enviar && $errores === []) {
                $invitacion->enviado_at = now();
            }
            $invitacion->save();

            if ($errores !== []) {
                return $this->pagina($invitacion, $respuestas, $errores, estado: 422);
            }

            return redirect()->route('formulario', $enviar ? [$token] : [$token, 'guardado' => 1], 303);
        });
    }

    private function buscar(string $token, bool $bloquear = false): FormularioInvitacion
    {
        return FormularioInvitacion::query()
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('anulado_at')
            ->when($bloquear, fn ($q) => $q->lockForUpdate())
            ->firstOrFail();
    }

    private function pagina(FormularioInvitacion $invitacion, array $respuestas, array $errores = [], ?string $aviso = null, int $estado = 200): Response
    {
        $definicion = DefinicionFormulario::desdeArray($invitacion->formulario->definicion);

        if ($invitacion->enviado_at !== null) {
            return response()->view('privado.enviado', ['titulo' => $definicion->datos['titulo'], 'invitacion' => $invitacion]);
        }

        return response()->view('privado.formulario', [
            'def' => $definicion->datos,
            'preguntas' => $definicion->preguntas(),
            'invitacion' => $invitacion,
            'respuestas' => $respuestas,
            'errores' => $errores,
            'aviso' => $aviso,
        ], $estado);
    }
}
