<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FunctionalArea extends Model
{
    protected $table = 'functional_areas';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'created_by',
        'updated_by'
    ];
     public static function boot()
    {
        parent::boot();
        static::creating(function ($area) {
            $area->slug = Str::slug($area->name);
        });
        static::updating(function ($area) {
            $area->slug = Str::slug($area->name);
        });
    }

   public function processes() {
        return $this->hasMany(Process::class);
    }
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
