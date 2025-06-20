<?php

namespace App\Models\Log;

use Illuminate\Database\Eloquent\Model;

class VehiculoLog extends Model
{
    protected $table = 'log.vehiculos';

    protected $fillable = [
        'vehiculo_id', 'codigo', 'placa', 'marca', 'modelo', 'anio', 'tipo', 'estado',
        'observaciones', 'fecha_cambio', 'usu_cambio', 'accion'
    ];

    public $timestamps = false;
}
