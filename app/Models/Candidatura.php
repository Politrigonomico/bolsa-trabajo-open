<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidatura extends Model
{
    const ETAPAS=['seleccion'=>'Preselección','derivado'=>'CV derivado','entrevista'=>'Entrevista','contratado'=>'Contratado','descartado'=>'Descartado'];
    protected $fillable=['postulante_id','estado'];
    public function postulante(){ return $this->belongsTo(Postulante::class); }
}
