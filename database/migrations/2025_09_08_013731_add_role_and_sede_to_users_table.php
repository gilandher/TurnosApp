<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // 1) Agregar columnas si no existen
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['ADMIN','TECNICO'])->default('TECNICO')->after('password');
            });
        }

        if (!Schema::hasColumn('users', 'sede_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('sede_id')->nullable()->after('role');
            });
        }

        // 2) Asegurar FK sede_id -> sedes(id) si no existe
        // MySQL no tiene "IF NOT EXISTS" para FKs; hacemos una verificación en information_schema
        $fkExists = DB::selectOne("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'users'
              AND COLUMN_NAME = 'sede_id'
              AND REFERENCED_TABLE_NAME = 'sedes'
              AND REFERENCED_COLUMN_NAME = 'id'
            LIMIT 1
        ");

        if (!$fkExists) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreign('sede_id')
                      ->references('id')->on('sedes')
                      ->nullOnDelete();
            });
        }
    }

    public function down(): void {
        // Quitar FK si existe
        Schema::table('users', function (Blueprint $table) {
            // nombre de la FK suele ser users_sede_id_foreign por convención
            try { $table->dropForeign(['sede_id']); } catch (\Throwable $e) {}
            if (Schema::hasColumn('users', 'sede_id')) {
                $table->dropColumn('sede_id');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
