<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SetTenantConnection
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
       public function handle($request, Closure $next)
    {
        $tenantId = session('tenant_id');
         $ignorePaths = [
            '/api/user/menu-permiso',
           
         ];
        if (in_array($request->path(), $ignorePaths)) {
            return $next($request);
        }
        $tenantId = session('tenant_id');

        if ($tenantId) {
            $tenant = Tenant::find($tenantId);
            if ($tenant) {
                $tenant->registerAsDatabaseConnection('tenant');
                DB::purge('tenant');
                DB::reconnect('tenant');
              
            }
        }
        Log::info('Tenant Connection:', [
            'tenant_id' => $tenantId,
            'connection' => $connectionName ?? null,
            'db_name' => $tenant->db_name ?? null,
        ]);
        return $next($request);
    }
}
