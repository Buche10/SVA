<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formulario extends Model
{
    protected $table = 'formularios';

    protected $fillable = ['definicion'];

    protected $casts = ['definicion' => 'encrypted:array'];

    public function invitaciones(): HasMany
    {
        return $this->hasMany(FormularioInvitacion::class)->orderBy('id');
    }
}
