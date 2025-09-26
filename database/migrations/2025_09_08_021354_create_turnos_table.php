<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();   // D, N, L
            $table->string('nombre');                 // Día, Noche, Libre
            $table->time('hora_inicio')->nullable();  // ej: 08:00
            $table->time('hora_fin')->nullable();     // ej: 17:00
            $table->string('color', 20)->default('#3b82f6'); // color en calendario
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('turnos');
    }
};
