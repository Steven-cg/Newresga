<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class Planta extends Model
{
   protected $table = 'maestros.plantas';

   protected $fillable = [
        'codigo',
        'descripcion',
        'direccion',
        'punto_emision',
        'fecha_crea',
        'usu_crea',
        'fecha_modi',
        'usu_modi'
    ];
    public $timestamps = false;


}
