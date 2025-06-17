<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\UserPermisoController;


Route::middleware(['web', 'auth:sanctum'])->get('/user', function (Request $request) {
    $user = $request->user()->load('tenants');
    $user->current_tenant_id = session('current_tenant_id'); 
    return $user;
});
Route::middleware(['web', 'auth:sanctum'])->post('/set-tenant', function (Request $request) {
    $tenantId = $request->input('tenant_id');

    // Cambiado de "where('id', $tenantId)" a "where('tenants.id', $tenantId)"
    if (!$request->user()->tenants()->where('tenants.id', $tenantId)->exists()) {
        return response()->json(['message' => 'Unauthorized tenant.'], 403);
    }

    session(['current_tenant_id' => $tenantId]);

    return response()->json(['message' => 'Tenant set.']);
});
Route::middleware(['web', 'auth:sanctum'])->get('/user/menu-permiso', [UserPermisoController::class, 'menuPermissions']);
