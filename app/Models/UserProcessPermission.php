<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProcessPermission extends Model
{
    protected $table = 'user_process_permission';
    protected $fillable = [
        'id',
        'user_id',
        'process_id',
        'permission_id',
        'allowed',
        'usu_crea',
        'fecha_crea',
        'usu_modi',
        'fecha_modi'
    ];
    public function process()
    {
        return $this->belongsTo(Process::class);
    }
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'usu_crea');
    }

    public function modifier()
    {
        return $this->belongsTo(User::class, 'usu_modi');
    }
}
