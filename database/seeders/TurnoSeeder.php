<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Turno;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        $turnos = [
            ['codigo'=>'P','nombre'=>'Turno P','color'=>'#2563eb'],
            ['codigo'=>'N','nombre'=>'Noche','color'=>'#1e293b'],
            ['codigo'=>'M','nombre'=>'Mañana','color'=>'#0ea5e9'],
            ['codigo'=>'S','nombre'=>'Sábado','color'=>'#f97316'],
            ['codigo'=>'F','nombre'=>'Festivo','color'=>'#f43f5e'],
            ['codigo'=>'E','nombre'=>'Especial','color'=>'#22c55e'],
            ['codigo'=>'B','nombre'=>'BackUp','color'=>'#8b5cf6'],
        ];

        foreach ($turnos as $t) {
            \App\Models\Turno::updateOrCreate(['codigo'=>$t['codigo']], $t);
        }
    }

}
