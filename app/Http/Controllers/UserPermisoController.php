<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Module;
use Illuminate\Support\Str;



class UserPermisoController extends Controller
{
    public function menuPermissions(Request $request)
        {
            $user = $request->user();

            // Cargar los módulos que tiene asignado el usuario con áreas y procesos que tienen permisos asignados
            $modules = $user->modules()->with([
                'functionalAreas.processes' => function ($query) use ($user) {
                    $query->whereHas('userPermissions', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
                }
            ])->get();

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
        }
            
    
    
    // public function menuPermissions(Request $request)
    // {
    //     $user = $request->user();

    //     // Cargar los módulos que tiene asignado el usuario
    //     $modules = $user->modules()->with([
    //         'functionalAreas.processes' => function ($query) use ($user) {
    //             $query->whereHas('userPermissions', function ($q) use ($user) {
    //                 $q->where('user_id', $user->id);
    //             });
    //         }
    //     ])->get();
    //     $sidebar = $modules->map(function ($module) {
    //         return [
    //             'title' => $module->name,
    //             'name' => Str::slug($module->name),
    //             'is_heading' => false,
    //             'is_active' => false,
    //             'link' => '', // vacía para módulos
    //             'class_name' => '',
    //             'is_icon_class' => true,
    //             'icon' => $module->icon ?? 'ri-record-circle-line',
    //             'children' => collect($module->functionalAreas)->map(function ($area) {
    //                 return [
    //                     'title' => $area->name,
    //                     'name' => Str::slug($area->name),
    //                     'is_heading' => false,
    //                     'is_active' => false,
    //                     'link' => '',
    //                     'class_name' => 'iq-submenu-data',
    //                     'is_icon_class' => true,
    //                     'icon' => $area->icon ?? 'ri-record-circle-line',
    //                     'children' => collect($area->processes)->map(function ($process) {
    //                         return [
    //                             'title' => $process->name,
    //                             'name' => $process->slug,
    //                             'is_active' => false,
    //                             'link' => ['name' => $process->route], // importante: nombre de ruta
    //                             'class_name' => '',
    //                             'is_icon_class' => true,
    //                             'icon' => $process->icon ?? 'ri-record-circle-line'
    //                         ];
    //                     })->values()->all()
    //                 ];
    //             })->filter(fn($area) => count($area['children']) > 0)->values()->all()
    //         ];
    //     })->filter(fn($module) => count($module['children']) > 0)->values()->all();

      
    //     // Permisos planos por proceso
    //     $permissions = $user->userPermissions()
    //         ->with(['process', 'permission'])
    //         ->get()
    //         ->map(function ($perm) {
    //             return [
    //                 'process_slug' => $perm->process->slug,
    //                 'permission' => $perm->permission->name
    //             ];
    //         });

    //     return response()->json([
    //         'menu' => $sidebar,
    //         'permissions' => $permissions,
    //     ]);
    // }
        
    
    
    // public function menuPermissions(Request $request)
    // {
    //     $user = $request->user();
    //     $modules = $user->modules()->with([
    //         'functionalAreas.processes' => function ($query) use ($user) {
    //             $query->whereHas('userPermissions', function ($q) use ($user) {
    //                 $q->where('user_id', $user->id);
    //             })->with(['userPermissions' => function ($q) use ($user) {
    //                 $q->where('user_id', $user->id)->with('permission');
    //             }]);
    //         }
    //     ])->get();
    //     return  $modules;
        

    //     // $modules = Module::with([
    //     //     'functionalAreas.processes' => function ($query) use ($user) {
    //     //         $query->whereHas('userPermissions', function ($q) use ($user) {
    //     //             $q->where('user_id', $user->id);
    //     //         })->with(['userPermissions' => function ($q) use ($user) {
    //     //             $q->where('user_id', $user->id)->with('permission');
    //     //         }]);
    //     //     }
    //     // ])
    //     // ->whereHas('functionalAreas.processes.userPermissions', function ($query) use ($user) {
    //     //     $query->where('user_id', $user->id);
    //     // })
    //     // ->get();

    //     //return $modules;

    //     // Generar estructura para el sidebar (3 niveles)
    //     $sidebar = $modules->map(function ($module) {
    //         return [
    //             'title' => $module->name,
    //             'name' => $module->slug ?? Str::slug($module->name),
    //             'is_heading' => false,
    //             'is_active' => false,
    //             'link' => '',
    //             'class_name' => '',
    //             'is_icon_class' => true,
    //             'icon' => $module->icon ?? 'ri-record-circle-line',
    //             'children' => collect($module->functionalAreas)->map(function ($area) {
    //                 return [
    //                     'title' => $area->name,
    //                     'name' => $area->slug ?? Str::slug($area->name),
    //                     'is_active' => false,
    //                     'link' => '',
    //                     'class_name' => '',
    //                     'is_icon_class' => true,
    //                     'icon' => $area->icon ?? 'ri-record-circle-line',
    //                     'children' => collect($area->processes)->map(function ($process) {
    //                         return [
    //                             'title' => $process->name,
    //                             'name' => $process->slug,
    //                             'is_active' => false,
    //                             'link' => ['name' => $process->route],
    //                             'class_name' => '',
    //                             'is_icon_class' => true,
    //                             'icon' => $process->icon ?? 'ri-record-circle-line'
    //                         ];
    //                     })->values()->all()
    //                 ];
    //             })->filter(fn($area) => count($area['children']) > 0)->values()->all()
    //         ];
    //     })->filter(fn($module) => count($module['children']) > 0)->values()->all();

    //     // Permisos planos por proceso
    //     $permissions = $user->userPermissions()
    //         ->with(['process', 'permission'])
    //         ->get()
    //         ->map(function ($perm) {
    //             return [
    //                 'process_slug' => $perm->process->slug,
    //                 'permission' => $perm->permission->name
    //             ];
    //         });

    //     return response()->json([
    //         'menu' => $sidebar,
    //         'permissions' => $permissions,
    //     ]);
    // }
}
