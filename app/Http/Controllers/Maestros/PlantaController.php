<?php

namespace App\Http\Controllers\Maestros;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maestros\Planta;

class PlantaController extends Controller
{
   public function index()
    {
        return Planta::on('tenant')->orderBy('id')->get(['id', 'descripcion', 'punto_emision']);
    }
}
