<?php

namespace App\Models\Logistica;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $table = 'logistica.rutas';


    protected $fillable = [
        'codigo', 'descripcion', 'ciudad', 'estado', 'observaciones',
        'fecha_crea', 'usu_crea', 'fecha_modi', 'usu_modi'
    ];

    public $timestamps = false;

    public function bitacoras()
    {
        return $this->hasMany(\App\Models\Auditoria\Bitacora::class, 'ruta_id');
    }
}
