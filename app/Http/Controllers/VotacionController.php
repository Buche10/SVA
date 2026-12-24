<?php

namespace App\Http\Controllers;

use App\Models\VotacionJugador;
use App\Models\VotacionSala;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Votación en vivo: el anfitrión proyecta las preguntas y cada persona vota desde su celular.
 * Los navegadores consultan el estado cada segundo; no hace falta WebSocket ni otro servicio.
 */
final class VotacionController
{
    private const HORAS = 48;

    /** Sin caracteres que se confundan al escribir el código a mano. */
    private const ALFABETO = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    public function pagina(?string $codigo = null): View
    {
        $this->purgar();

        return view('privado.votar', ['codigo' => strtoupper((string) $codigo)]);
    }

    public function crear(Request $request): JsonResponse
    {
        abort_unless(hash_equals((string) config('votacion.clave_hash'), hash('sha256', (string) $request->string('clave'))), 403);

        $v = Validator::make($request->all(), [
            'preguntas' => ['required', 'array', 'list', 'min:1', 'max:40'],
            'preguntas.*.t' => ['required', 'string', 'max:120'],
            'preguntas.*.emoji' => ['required', 'string', 'max:16'],
            'preguntas.*.color' => ['required', 'regex:/^#[0-9a-f]{6}$/i'],
            'preguntas.*.op' => ['required', 'array', 'list', 'min:2', 'max:4'],
            'preguntas.*.op.*' => ['required', 'string', 'max:80'],
        ]);
        if ($v->fails()) {
            return response()->json(['error' => 'Preguntas no válidas.'], 422);
        }

        $this->purgar();
        do {
            $codigo = implode('', array_map(fn () => self::ALFABETO[random_int(0, strlen(self::ALFABETO) - 1)], range(1, 6)));
        } while (VotacionSala::where('codigo', $codigo)->exists());

        $anfitrion = Str::random(48);
        VotacionSala::create([
            'codigo' => $codigo,
            'anfitrion_hash' => hash('sha256', $anfitrion),
            'preguntas' => $v->validated()['preguntas'],
        ]);

        return response()->json(['codigo' => $codigo, 'anfitrion' => $anfitrion], 201);
    }

    public function entrar(Request $request, string $codigo): JsonResponse
    {
        $sala = $this->sala($codigo);
        $apodo = Str::limit(trim((string) preg_replace('/[\p{C}\s]+/u', ' ', (string) $request->string('apodo'))), 18, '');
        if ($apodo === '') {
            return response()->json(['error' => 'Escribe tu apodo.'], 422);
        }
        if ($sala->fase === 'fin') {
            return response()->json(['error' => 'Esta votación ya terminó.'], 409);
        }

        $token = Str::random(48);

        return DB::transaction(function () use ($sala, $apodo, $token) {
            VotacionSala::whereKey($sala->id)->lockForUpdate()->first();
            $apodos = $sala->jugadores()->get()->map(fn (VotacionJugador $j) => mb_strtolower($j->apodo));
            if ($apodos->count() >= (int) config('votacion.max_jugadores')) {
                return response()->json(['error' => 'La sala está llena.'], 409);
            }
            if ($apodos->contains(mb_strtolower($apodo))) {
                return response()->json(['error' => 'Ese apodo ya está en la sala. Prueba con otro.'], 409);
            }
            $sala->jugadores()->create(['token_hash' => hash('sha256', $token), 'apodo' => $apodo]);

            return response()->json(['token' => $token, 'apodo' => $apodo], 201);
        });
    }

    public function estado(Request $request, string $codigo): JsonResponse
    {
        $sala = $this->sala($codigo);
        $jugador = $this->esAnfitrion($request, $sala) ? null : $this->jugador($request, $sala);

        return response()->json($this->datos($sala, $jugador));
    }

    public function votar(Request $request, string $codigo): JsonResponse
    {
        $sala = $this->sala($codigo);
        $jugador = $this->jugador($request, $sala);
        $pregunta = $request->integer('pregunta', -1);
        $opcion = $request->integer('opcion', -1);

        // Medio segundo de gracia por la demora de la red.
        $abierta = $sala->fase === 'pregunta' && $sala->actual === $pregunta && $this->ahora() <= $sala->cierra_ms + 500;
        if ($abierta && isset($sala->preguntas[$pregunta]['op'][$opcion])) {
            DB::table('votacion_votos')->insertOrIgnore([
                'sala_id' => $sala->id, 'jugador_id' => $jugador->id, 'pregunta' => $pregunta, 'opcion' => $opcion,
            ]);
        }

        return response()->json($this->datos($sala, $jugador));
    }

    public function controlar(Request $request, string $codigo): JsonResponse
    {
        $sala = $this->sala($codigo);
        abort_unless($this->esAnfitrion($request, $sala), 403);

        $n = $request->integer('pregunta', -1);
        $total = count($sala->preguntas);

        // Cada paso exige la fase anterior: un doble toque no salta preguntas.
        $cambio = match ((string) $request->string('accion')) {
            'abrir' => in_array($sala->fase, ['espera', 'resultado'], true) && $n === $sala->actual + 1 && $n < $total
                ? ['fase' => 'pregunta', 'actual' => $n, 'cierra_ms' => $this->ahora() + 1000 * (int) config('votacion.segundos')] : null,
            'cerrar' => $sala->fase === 'pregunta' && $n === $sala->actual ? ['fase' => 'resultado'] : null,
            'terminar' => $sala->fase === 'resultado' && $sala->actual === $total - 1 ? ['fase' => 'fin'] : null,
            default => null,
        };
        if ($cambio !== null) {
            $sala->update($cambio);
        }

        return response()->json($this->datos($sala, null));
    }

    public function borrar(Request $request, string $codigo): JsonResponse
    {
        $sala = $this->sala($codigo);
        abort_unless($this->esAnfitrion($request, $sala), 403);
        $sala->delete();

        return response()->json(['ok' => true]);
    }

    /** Estado de la sala. Los conteos solo salen cuando la pregunta ya se cerró. */
    private function datos(VotacionSala $sala, ?VotacionJugador $jugador): array
    {
        $datos = [
            'fase' => $sala->fase,
            'actual' => $sala->actual,
            'total' => count($sala->preguntas),
            'jugadores' => $sala->jugadores()->count(),
        ];

        if (in_array($sala->fase, ['pregunta', 'resultado'], true)) {
            $datos['pregunta'] = $sala->preguntas[$sala->actual];
            $votos = DB::table('votacion_votos')->where('sala_id', $sala->id)->where('pregunta', $sala->actual);
            $datos['votaron'] = (clone $votos)->count();
            $datos['restan'] = max(0, $sala->cierra_ms - $this->ahora());
            if ($sala->fase === 'resultado') {
                $datos['conteos'] = $this->conteos($sala)[$sala->actual];
            }
            if ($jugador !== null) {
                $mio = (clone $votos)->where('jugador_id', $jugador->id)->value('opcion');
                $datos['mio'] = $mio === null ? null : (int) $mio;
            }
        }

        if ($sala->fase === 'fin') {
            $datos['resumen'] = array_map(function (array $p, array $n) {
                $max = max($n);

                return ['t' => $p['t'], 'emoji' => $p['emoji'], 'votos' => $max, 'total' => array_sum($n),
                    'ganan' => $max === 0 ? [] : array_values(array_intersect_key($p['op'], array_filter($n, fn (int $x) => $x === $max)))];
            }, $sala->preguntas, $this->conteos($sala));
        }

        if ($jugador === null) {
            $datos['apodos'] = $sala->jugadores()->get()->pluck('apodo')->all();
        }

        return $datos;
    }

    /** @return array<int, array<int, int>> votos por pregunta y opción */
    private function conteos(VotacionSala $sala): array
    {
        $n = array_map(fn (array $p) => array_fill(0, count($p['op']), 0), $sala->preguntas);
        $filas = DB::table('votacion_votos')->where('sala_id', $sala->id)
            ->groupBy('pregunta', 'opcion')->select('pregunta', 'opcion', DB::raw('count(*) as n'))->get();
        foreach ($filas as $f) {
            $n[(int) $f->pregunta][(int) $f->opcion] = (int) $f->n;
        }

        return $n;
    }

    private function sala(string $codigo): VotacionSala
    {
        return VotacionSala::where('codigo', strtoupper($codigo))->where('created_at', '>', now()->subHours(self::HORAS))->firstOrFail();
    }

    private function esAnfitrion(Request $request, VotacionSala $sala): bool
    {
        return hash_equals($sala->anfitrion_hash, hash('sha256', (string) $request->header('X-Anfitrion')));
    }

    private function jugador(Request $request, VotacionSala $sala): VotacionJugador
    {
        $jugador = $sala->jugadores()->where('token_hash', hash('sha256', (string) $request->header('X-Votante')))->first();
        abort_if($jugador === null, 403);

        return $jugador;
    }

    private function purgar(): void
    {
        VotacionSala::where('created_at', '<=', now()->subHours(self::HORAS))->delete();
    }

    private function ahora(): int
    {
        return (int) now()->getTimestampMs();
    }
}
