<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Module extends Model
{
    protected $table = 'modules';
    protected $fillable = ['id', 'name','slug','icon', 'created_at', 'updated_at','created_by','updated_by'];
    public static function boot()
    {
        parent::boot();
        static::creating(function ($module) {
            $module->slug = Str::slug($module->name);
        });
        static::updating(function ($module) {
            $module->slug = Str::slug($module->name);
        });
    }
    
    public function functionalAreas()
    {
        return $this->hasMany(FunctionalArea::class);
    }
    public function userModules()
    {
        return $this->belongsToMany(User::class, 'user_module', 'module_id', 'user_id');
    }
   
}
