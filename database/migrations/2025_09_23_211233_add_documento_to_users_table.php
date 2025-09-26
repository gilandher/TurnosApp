<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // crea la columna si no existe
            if (!Schema::hasColumn('users', 'documento')) {
                $table->string('documento', 50)->nullable()->unique()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'documento')) {
                $table->dropUnique(['documento']);
                $table->dropColumn('documento');
            }
        });
    }
};
