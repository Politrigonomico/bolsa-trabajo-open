<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rubro extends Model
{
    protected $table = 'rubros';

    protected $fillable = [
        'rubro',
    ];

    public function postulantes()
    {
        return $this->hasMany(Postulante::class);
    }
    // Eliminamos empresas() para evitar fallos de relación.
}