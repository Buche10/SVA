<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VotacionSala extends Model
{
    protected $table = 'votacion_salas';

    protected $fillable = ['codigo', 'anfitrion_hash', 'preguntas', 'fase', 'actual', 'cierra_ms'];

    protected $attributes = ['fase' => 'espera', 'actual' => -1, 'cierra_ms' => 0];

    protected $casts = ['preguntas' => 'encrypted:array', 'actual' => 'integer', 'cierra_ms' => 'integer'];

    public function jugadores(): HasMany
    {
        return $this->hasMany(VotacionJugador::class, 'sala_id')->orderBy('id');
    }
}
