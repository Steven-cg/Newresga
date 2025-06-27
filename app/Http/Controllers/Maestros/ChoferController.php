<?php

namespace App\Http\Controllers\Maestros;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maestros\Persona;

class ChoferController extends Controller
{
    public function index()
    {
        
           $choferes = Persona::on('tenant')->whereHas('tipos', function($q){
                $q->where('tipo', 'CHOFER')
                  ->where('estado', 'Activo');
            })
            ->with(['tipos' => function($q){
                $q->where('tipo', 'CHOFER')->where('estado', 'Activo');
            }])
            ->orderBy('nombre')
            ->get()
            ->map(function($p){
                $tipo = $p->tipos->first(); 
                return [
                    'id' => $p->id,
                    'nombre' => $p->nombre,
                    'apellido' => $p->apellido,
                    'cedula' => $p->cedula,
                    'licencia' => $tipo ? $tipo->licencia : null,
                ];
            });

        return response()->json($choferes);
    }
}
