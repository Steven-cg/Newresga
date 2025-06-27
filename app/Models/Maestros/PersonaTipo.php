<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class PersonaTipo extends Model
{
    protected $table = 'maestros.persona_tipo';


    public $timestamps = false;

        protected $fillable = [
        'tipo','licencia','fecha_vencimiento_licencia','limite_credito','usu_crea','usu_modi','fecha_crea','fecha_modi'
    ];
      public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }
}
