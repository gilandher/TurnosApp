<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asignacion extends Model
{
    protected $table = 'asignaciones';

    protected $fillable = ['user_id','turno_id','sede_id','fecha'];

    // Clave para que $a->fecha->toDateString() funcione
    protected $casts = [
        'fecha' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function turno(): BelongsTo { return $this->belongsTo(Turno::class); }
    public function sede(): BelongsTo  { return $this->belongsTo(Sede::class);  }
}
