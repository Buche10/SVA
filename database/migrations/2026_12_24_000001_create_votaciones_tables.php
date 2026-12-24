<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Votaciones en vivo: una sala por evento, con apodos y un voto por persona y pregunta. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votacion_salas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 6)->unique();
            $table->char('anfitrion_hash', 64);
            $table->longText('preguntas');
            $table->string('fase', 12)->default('espera');
            $table->smallInteger('actual')->default(-1);
            $table->unsignedBigInteger('cierra_ms')->default(0);
            $table->timestamps();
        });

        Schema::create('votacion_jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sala_id')->constrained('votacion_salas')->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->text('apodo');
            $table->timestamps();
        });

        Schema::create('votacion_votos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sala_id')->constrained('votacion_salas')->cascadeOnDelete();
            $table->foreignId('jugador_id')->constrained('votacion_jugadores')->cascadeOnDelete();
            $table->smallInteger('pregunta');
            $table->smallInteger('opcion');
            $table->unique(['jugador_id', 'pregunta']);
            $table->index(['sala_id', 'pregunta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votacion_votos');
        Schema::dropIfExists('votacion_jugadores');
        Schema::dropIfExists('votacion_salas');
    }
};
