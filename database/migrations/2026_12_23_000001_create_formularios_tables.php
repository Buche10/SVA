<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Formularios privados por invitación. Los textos se guardan cifrados con APP_KEY;
 * el enlace se busca por su huella (token_hash).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formularios', function (Blueprint $table) {
            $table->id();
            $table->longText('definicion');
            $table->timestamps();
        });

        Schema::create('formulario_invitaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulario_id')->constrained('formularios')->cascadeOnDelete();
            $table->text('etiqueta');
            $table->char('token_hash', 64)->unique();
            $table->text('token');
            $table->longText('respuestas')->nullable();
            $table->unsignedInteger('version')->default(0);
            $table->timestamp('guardado_at')->nullable();
            $table->timestamp('enviado_at')->nullable();
            $table->timestamp('anulado_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulario_invitaciones');
        Schema::dropIfExists('formularios');
    }
};
