<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Registrar TurnoSeeder
        $this->call([
            TurnoSeeder::class,
        ]);

        // Aquí puedes agregar otros seeders si los tienes
        // $this->call(UserSeeder::class);
    }
}

