<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\UserPermisoController;
use App\Http\Controllers\Auditoria\AuditoriaController;
use App\Http\Controllers\Logistica\RutaController;
use App\Http\Controllers\Maestros\ChoferController;
use App\Http\Controllers\Maestros\PlantaController;
use App\Http\Controllers\Auditoria\BitacoraController;



Route::middleware(['web', 'auth:sanctum'])->get('/user', function (Request $request) {
    $user = $request->user()->load('tenants');
    $user->current_tenant_id = session('tenant_id'); 
    return $user;
});
Route::middleware(['web', 'auth:sanctum'])->post('/set-tenant', function (Request $request) {
    $tenantId = $request->input('tenant_id');

    // Cambiado de "where('id', $tenantId)" a "where('tenants.id', $tenantId)"
    if (!$request->user()->tenants()->where('tenants.id', $tenantId)->exists()) {
        return response()->json(['message' => 'Unauthorized tenant.'], 403);
    }

        session(['tenant_id' => $tenantId]);

    return response()->json(['message' => 'Tenant set.', 'tenant_id' => $tenantId]);
});
Route::middleware(['web', 'auth:sanctum'])->get('/user/menu-permiso', [UserPermisoController::class, 'menuPermissions']);


Route::middleware(['auth:sanctum', 'web'])->get('/auditoria/buscar-guia-smartest', [AuditoriaController::class, 'buscarGuiaDespSmart']);
Route::middleware(['auth:sanctum', 'web'])->get('/logistica/rutas', [RutaController::class, 'index']);
Route::middleware(['auth:sanctum', 'web'])->get('/maestros/choferes', [ChoferController::class, 'index']);
Route::middleware(['auth:sanctum', 'web'])->get('/maestros/plantas', [PlantaController::class, 'index']);
Route::middleware(['auth:sanctum', 'web'])->post('/auditoria/bitacoras', [BitacoraController::class, 'store']);