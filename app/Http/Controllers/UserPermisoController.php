<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;



class UserPermisoController extends Controller
{
    public function menuPermissions(Request $request)
        {
            try {
                $user = $request->user();
                $tenantId = session('tenant_id'); 
                Log::info("El tenant activo es: " . $tenantId);

                if (!$tenantId) {
                    return response()->json(['message' => 'Empresa no seleccionada.'], 400);
                }

                
                $modules = $user->modules()
                ->with([
                    'functionalAreas.processes' => function ($query) use ($user, $tenantId) {
                        $query->whereHas('userPermissions', function ($q) use ($user, $tenantId) {
                            $q->where('user_id', $user->id)
                            ->where('tenant_id', $tenantId);
                        });
                    }
                ])
                ->whereHas('userModules', function ($q) use ($user, $tenantId) {
                    $q->where('user_id', $user->id)
                    ->where('tenant_id', $tenantId);
                })
                ->get();

                // Generar estructura del menú
                $sidebar = $modules->map(function ($module) {
                    return [
                        'title' => $module->name,
                        'name' => Str::slug($module->name),
                        'is_heading' => false,
                        'is_active' => false,
                        'link' => ['name' => ''],
                        'class_name' => '',
                        'is_icon_class' => true,
                        'icon' => $module->icon ?? 'ri-record-circle-line',
                        'children' => collect($module->functionalAreas)->map(function ($area) {
                            return [
                                'title' => $area->name,
                                'name' => Str::slug($area->name),
                                'is_heading' => false,
                                'is_active' => false,
                                'link' => ['name' => ''],
                                'class_name' => 'iq-submenu-data',
                                'is_icon_class' => true,
                                'icon' => $area->icon ?? 'ri-record-circle-line',
                                'children' => collect($area->processes)->map(function ($process) {
                                    return [
                                        'title' => $process->name,
                                        'name' => $process->slug,
                                        'is_active' => false,
                                        'link' => ['name' => $process->route ?? ''],
                                        'class_name' => '',
                                        'is_icon_class' => true,
                                        'icon' => $process->icon ?? 'ri-record-circle-line'
                                    ];
                                })->values()->all()
                            ];
                        })->filter(fn($area) => count($area['children']) > 0)->values()->all()
                    ];
                })->filter(fn($module) => count($module['children']) > 0)->values()->all();

                // Permisos planos por proceso
                $permissions = $user->userPermissions()
                    ->with(['process', 'permission'])
                    ->where('tenant_id', $tenantId)
                    ->get()
                    ->map(function ($perm) {
                        return [
                            'process_slug' => $perm->process->slug,
                            'permission' => $perm->permission->name
                        ];
                    });

                return response()->json([
                    'menu' => $sidebar,
                    'permissions' => $permissions,
                ]);

            }catch (\Exception $e) {
                return response()->json([
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ], 500);
            }
            
            
           
        }
            
    
    
}
