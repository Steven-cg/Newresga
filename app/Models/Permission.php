<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Permission extends Model
{
    protected $table = 'permissions';

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function userPermissions()
    {
        return $this->hasMany(UserProcessPermission::class);
    }
}