<?php

namespace App\Models\Auditoria;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'auditoria.bitacoras';

    protected $fillable = [
        'tipo',
        'vehiculo_tipo',
        'vehiculo_id',
        'vehiculo',
        'chofer_id',
        'ruta_id',
        'planta_id',
        'guias',
        'observaciones',
        'viaje',
        'fecha',
        'fecha_crea',
        'usu_crea',
    ];
    public $timestamps = false; 

   
    protected $casts = [
        'guias' => 'array',
        'fecha' => 'date',
        'fecha_crea' => 'datetime',
    ];

    public function chofer()
    {
        return $this->belongsTo(\App\Models\Maestros\Persona::class, 'chofer_id');
    }

    public function vehiculo()
    {
        return $this->belongsTo(\App\Models\Logistica\Vehiculo::class, 'vehiculo_id');
    }

    public function ruta()
    {
        return $this->belongsTo(\App\Models\Logistica\Ruta::class, 'ruta_id');
    }

    public function planta()
    {
        return $this->belongsTo(\App\Models\Maestros\Planta::class, 'planta_id');
    }
}
