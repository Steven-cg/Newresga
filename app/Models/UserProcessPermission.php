<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProcessPermission extends Model
{
    protected $table = 'user_process_permission';
    protected $fillable = ['id', 'user_id', 'process_id','permission_id','allowed', 'created_at', 'updated_at'];
    public function process()
    {
        return $this->belongsTo(Process::class);
    }
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}
