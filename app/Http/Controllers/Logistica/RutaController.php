<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Logistica\Ruta;
use App\Models\Tenant;

class RutaController extends Controller
{
     public function index()
    {
        
        
        $rutas =Ruta::on('tenant')->where('estado', 'Activo')->orderBy('descripcion')->get(['id', 'codigo', 'descripcion', 'ciudad']);
        return $rutas;
      
    }
}
