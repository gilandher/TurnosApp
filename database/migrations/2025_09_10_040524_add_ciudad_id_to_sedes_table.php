<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('sedes', function (Blueprint $table) {
            if (!Schema::hasColumn('sedes','ciudad_id')) {
                $table->foreignId('ciudad_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('ciudades')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void {
        Schema::table('sedes', function (Blueprint $table) {
            try { $table->dropConstrainedForeignId('ciudad_id'); } catch (\Throwable $e) {}
        });
    }
};
