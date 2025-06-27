<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Auditoria\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 use App\Libraries\SRI_XadesSigner;
use Illuminate\Support\Carbon;

class AuditoriaController extends Controller
{
     public function buscarGuiaDespSmart(Request $request){

       

        // $p12 = storage_path('C:/xmlEj/firma.p12');  
        // $clave = 'clave';
        // $xmlPath = storage_path('C:/xmlEj/Factura.xml');  // Cambia si tu ruta es distinta

        // $signer = new SRI_XadesSigner($p12, $clave);
        // $xmlDoc = $signer->loadXML($xmlPath);
        
        // $xmlFirmado = $signer->signXML($xmlDoc);
        // $xmlFirmado->save($xmlPath); 
        //Tonny
        // $p12 = "C:\\xmlEj\\firma.p12";
        // $clave = 'Barcelona1994';
        // $xmlPath = "C:\\xmlEj\\Factura.xml";    
        // $signer = new SRI_XadesSigner($p12, $clave);
        // $xmlDoc = $signer->loadXML($xmlPath);
        // $xmlFirmado = $signer->signXML($xmlDoc);
        // $xmlFirmado->save("C:\\xmlEj\\Factura_firmada.xml");
          $fechaEntrada = $request->fecha;
          $fechaSolo = explode(',', $fechaEntrada)[0];
          $fecha = \Carbon\Carbon::createFromFormat('d/m/Y', trim($fechaSolo))->format('Y-m-d');

          $ultimoViaje = Bitacora::on('tenant')
                ->where('vehiculo', $request->camion)
                ->where('fecha', $fecha)
                ->max('viaje');

          $proximoViaje = $ultimoViaje ? $ultimoViaje + 1 : 1;

        
        

        $legacyTenant = Tenant::where('name', 'Smartest')->first();
         if (!$legacyTenant) {
            return response()->json(['error' => 'Base legacy no encontrada'], 404);
        }
        $connectionName = $legacyTenant->registerAsDatabaseConnection('Smartest');
        $fecha = $request->fecha;
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}/', $fecha, $match)) {
            [$d, $m, $y] = explode('/', $match[0]);
            $fecha = "$y-$m-$d";
        }

        $guiaDesp = DB::connection($connectionName)
            ->table('TBBIT_GUIADESP as t')
            ->join('ARCLIENTE as a', 't.gdp_chofer_cliente', '=', 'a.CODIGO')
            ->where('t.gdp_bodega_carro', $request->camion)
            ->whereDate('t.gdp_fecha', $fecha) 
            ->get();

        
         if (!$guiaDesp) {
            return response()->json(['message' => 'No se encontró guía de despacho para ese camión en esa fecha'], 404);
        }
        

        return response()->json(['guia' => $guiaDesp ,'proximo_viaje' => $proximoViaje]);

     }
}
