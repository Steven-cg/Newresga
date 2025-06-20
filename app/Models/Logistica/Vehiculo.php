<?php

namespace App\Models\Logistica;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $table = 'logistica.vehiculos';

    protected $fillable = [
            'codigo', 'placa', 'marca', 'modelo', 'anio', 'tipo', 'estado', 'observaciones',
            'fecha_crea', 'usu_crea', 'fecha_modi', 'usu_modi'
        ];

    public $timestamps = false;

    public function bitacoras()
    {
        return $this->hasMany(\App\Models\Auditoria\Bitacora::class, 'vehiculo_id');
    }


}
