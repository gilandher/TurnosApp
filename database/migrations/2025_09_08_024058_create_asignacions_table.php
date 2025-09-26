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

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('turno_id')->constrained('turnos')->cascadeOnDelete();
            $table->foreignId('sede_id')->constrained('sedes')->cascadeOnDelete();

            $table->date('fecha')->index();

            $table->timestamps();

            $table->unique(['user_id', 'fecha'], 'uniq_user_fecha'); // 1 asignación por día por usuario
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};

