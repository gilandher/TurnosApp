<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ciudad;
use App\Models\User;
use App\Models\Asignacion;

class Sede extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'ciudad_id'];

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'ciudad_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'sede_id');
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class, 'sede_id');
    }
}
