<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Auditoria\Bitacora;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class BitacoraController extends Controller
{
    public function store(Request $request)
    {
      
        $data = $request->validate([
            'tipo' => 'required|in:I,S',
            'vehiculo' => 'required',
            'vehiculo_id' => 'nullable|integer',
            'camion' => 'nullable|string|max:30',
            'chofer' => 'required|integer',
            'ruta' => 'required|integer',
            'planta' => 'required|integer',
            'guias' => 'required|array',
            'fecha' => 'required|date',
        ]);

        $db = \DB::connection('tenant');
        // if ($data['vehiculo_id'] && !$db->table('logistica.vehiculos')->where('id', $data['vehiculo_id'])->exists()) {
        //     return response()->json(['error' => 'El vehículo no existe.'], 422);
        // }
        if (!$db->table('maestros.personas')->where('id', $data['chofer'])->exists()) {
            return response()->json(['error' => 'El chofer no existe.'], 422);
        }
        if (!$db->table('logistica.rutas')->where('id', $data['ruta'])->exists()) {
            return response()->json(['error' => 'La ruta no existe.'], 422);
        }
        if (!$db->table('maestros.plantas')->where('id', $data['planta'])->exists()) {
            return response()->json(['error' => 'La planta no existe.'], 422);
        }
        $fecha = Carbon::parse($data['fecha'])->format('Y-m-d');
        $ultimoViaje = Bitacora::on('tenant')->where('vehiculo', $request->camion)
            ->where('planta_id', $request->planta)
            ->where('ruta_id', $request->ruta)
            ->where('fecha', $request->fecha)
            ->max('viaje');

        $viajeNuevo = $ultimoViaje ? $ultimoViaje + 1 : 1;

        $bitacora = Bitacora::on('tenant')->create([
            'tipo'           => $request->tipo,
            'vehiculo_tipo'  => $request->vehiculo,
            'vehiculo_id'    => $request->vehiculo_id,
            'vehiculo'       => $request->camion,
            'chofer_id'      => $request->chofer,
            'ruta_id'        => $request->ruta,
            'planta_id'      => $request->planta,
            'guias'          => $request->guias, 
            'observaciones'  => $request->observaciones,
            'viaje'          => $viajeNuevo,
            'fecha'          => $request->fecha,
            'usu_crea'       => Auth::id(),
            'fecha_crea'     => now(),
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Bitácora registrada correctamente',
            'bitacora' => $bitacora,
        ]);
    }
}
