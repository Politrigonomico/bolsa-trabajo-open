<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Localidad extends Model
{
    protected $table = 'localidades';
    
    protected $fillable = [
        'nombre',
        'provincia',
        'codigo_postal',
    ];
    
    // Eliminamos la relación postulantes() porque 'localidad' se guarda como texto plano en la BD.
}