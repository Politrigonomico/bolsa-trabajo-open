<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacante extends Model
{
    protected $fillable=['titulo','empresa_id','rubro_id','localidad','cupos','requisitos'];
    public function empresa(){ return $this->belongsTo(Empresa::class); }
    public function rubro(){ return $this->belongsTo(Rubro::class); }
    public function candidaturas(){ return $this->hasMany(Candidatura::class); }
}
