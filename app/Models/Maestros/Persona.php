<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'maestros.personas';

      protected $fillable = [
        'nombre', 'apellido', 'cedula','telefono','email','user_id','observaciones','foto','usu_crea','fecha_crea','fecha_modi'
      
    ];
    public $timestamps = false;

    public function tipos()
    {
        return $this->hasMany(\App\Models\Maestros\PersonaTipo::class, 'persona_id', 'id');
    }
}
