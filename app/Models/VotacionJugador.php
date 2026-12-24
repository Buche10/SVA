<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VotacionJugador extends Model
{
    protected $table = 'votacion_jugadores';

    protected $fillable = ['token_hash', 'apodo'];

    protected $casts = ['apodo' => 'encrypted'];
}
