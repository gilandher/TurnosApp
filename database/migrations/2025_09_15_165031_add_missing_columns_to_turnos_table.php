<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agrega SOLO si faltan (seguro aunque la tabla ya tenga algunas)
        if (!Schema::hasColumn('turnos', 'nombre')) {
            Schema::table('turnos', function (Blueprint $table) {
                $table->string('nombre')->nullable()->after('codigo');
            });
        }
        if (!Schema::hasColumn('turnos', 'horas_diarias')) {
            Schema::table('turnos', function (Blueprint $table) {
                $table->unsignedTinyInteger('horas_diarias')->nullable()->after('nombre');
            });
        }
        if (!Schema::hasColumn('turnos', 'horas_semanales')) {
            Schema::table('turnos', function (Blueprint $table) {
                $table->unsignedTinyInteger('horas_semanales')->nullable()->after('horas_diarias');
            });
        }
        if (!Schema::hasColumn('turnos', 'dias')) {
            Schema::table('turnos', function (Blueprint $table) {
                $table->string('dias')->nullable()->after('horas_semanales');
            });
        }
        if (!Schema::hasColumn('turnos', 'horario')) {
            Schema::table('turnos', function (Blueprint $table) {
                $table->string('horario')->nullable()->after('dias');
            });
        }
        if (!Schema::hasColumn('turnos', 'color')) {
            Schema::table('turnos', function (Blueprint $table) {
                $table->string('color', 9)->nullable()->after('horario');
            });
        }
    }

    public function down(): void
    {
        // Nota: en SQLite para dropear columnas puede requerirse doctrine/dbal.
        if (Schema::hasColumn('turnos', 'color')) {
            Schema::table('turnos', function (Blueprint $table) { $table->dropColumn('color'); });
        }
        if (Schema::hasColumn('turnos', 'horario')) {
            Schema::table('turnos', function (Blueprint $table) { $table->dropColumn('horario'); });
        }
        if (Schema::hasColumn('turnos', 'dias')) {
            Schema::table('turnos', function (Blueprint $table) { $table->dropColumn('dias'); });
        }
        if (Schema::hasColumn('turnos', 'horas_semanales')) {
            Schema::table('turnos', function (Blueprint $table) { $table->dropColumn('horas_semanales'); });
        }
        if (Schema::hasColumn('turnos', 'horas_diarias')) {
            Schema::table('turnos', function (Blueprint $table) { $table->dropColumn('horas_diarias'); });
        }
        if (Schema::hasColumn('turnos', 'nombre')) {
            Schema::table('turnos', function (Blueprint $table) { $table->dropColumn('nombre'); });
        }
    }
};

