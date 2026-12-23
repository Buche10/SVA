<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FormularioInvitacion extends Model
{
    protected $table = 'formulario_invitaciones';

    protected $fillable = ['etiqueta', 'token', 'token_hash'];

    protected $casts = [
        'etiqueta' => 'encrypted',
        'token' => 'encrypted',
        'respuestas' => 'encrypted:array',
        'version' => 'integer',
        'guardado_at' => 'datetime',
        'enviado_at' => 'datetime',
        'anulado_at' => 'datetime',
    ];

    public function formulario(): BelongsTo
    {
        return $this->belongsTo(Formulario::class);
    }

    public static function crearPara(Formulario $formulario, string $etiqueta): self
    {
        $token = Str::random(48);

        return $formulario->invitaciones()->create([
            'etiqueta' => $etiqueta,
            'token' => $token,
            'token_hash' => hash('sha256', $token),
        ]);
    }

    public function estado(): string
    {
        return match (true) {
            $this->anulado_at !== null => 'Anulado',
            $this->enviado_at !== null => 'Enviado',
            $this->guardado_at !== null => 'En borrador',
            default => 'Sin empezar',
        };
    }
}
