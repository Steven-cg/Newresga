<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Process extends Model
{
      protected $table = 'processes';
    protected $fillable = ['id', 'functional_area_id','slug', 'name','route','icon','created_at', 'updated_at'];
    public static function boot()
    {
        parent::boot();
        static::creating(function ($process) {
            $process->slug = Str::slug($process->name);
        });
        static::updating(function ($process) {
            $process->slug = Str::slug($process->name);
        });
    }
    public function functionalArea()
    {
        return $this->belongsTo(FunctionalArea::class);
    }

    public function userPermissions()
    {
        return $this->hasMany(UserProcessPermission::class);
    }
}
