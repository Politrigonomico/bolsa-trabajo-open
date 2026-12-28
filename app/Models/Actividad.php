<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $fillable = [
        'fecha',
        'categoria',
        'titulo',
        'descripcion',
        'es_pendiente',
        'completada',
    ];

    protected $casts = [
        'fecha' => 'date',
        'es_pendiente' => 'boolean',
        'completada' => 'boolean',
    ];
}
