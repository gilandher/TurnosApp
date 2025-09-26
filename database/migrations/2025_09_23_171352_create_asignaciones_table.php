<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id();

            // Requiere tablas: users, turnos, sedes (ya las tienes)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('turno_id')->constrained('turnos')->cascadeOnDelete();
            $table->foreignId('sede_id')->constrained('sedes')->cascadeOnDelete();

            $table->date('fecha')->index();
            $table->timestamps();

            // Evita duplicados de un usuario en el mismo día (ajústalo si no aplica)
            $table->unique(['user_id', 'fecha'], 'uniq_user_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};
