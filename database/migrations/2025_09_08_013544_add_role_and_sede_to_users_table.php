<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // Agregar role si NO existe
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['ADMIN','TECNICO'])->default('TECNICO')->after('password');
            });
        }

        // Agregar sede_id si NO existe
        if (!Schema::hasColumn('users', 'sede_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('sede_id')->nullable()->after('role');
            });
        }

        // Agregar FK sede_id -> sedes(id) si no existe
        $fk = DB::selectOne("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'users'
              AND COLUMN_NAME = 'sede_id'
              AND REFERENCED_TABLE_NAME = 'sedes'
              AND REFERENCED_COLUMN_NAME = 'id'
            LIMIT 1
        ");
        if (!$fk && Schema::hasColumn('users','sede_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreign('sede_id')
                      ->references('id')->on('sedes')
                      ->nullOnDelete();
            });
        }
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            try { $table->dropForeign(['sede_id']); } catch (\Throwable $e) {}
            if (Schema::hasColumn('users','sede_id')) $table->dropColumn('sede_id');
            if (Schema::hasColumn('users','role'))    $table->dropColumn('role');
        });
    }
};
