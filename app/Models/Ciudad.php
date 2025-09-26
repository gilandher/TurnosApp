<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    use HasFactory;

    protected $table = 'ciudades';     // 👈 importante (tabla en español)
    protected $fillable = ['nombre'];

    public function sedes()
    {
        return $this->hasMany(Sede::class, 'ciudad_id');
    }
}
