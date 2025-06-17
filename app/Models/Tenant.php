<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;


class Tenant extends Model
{
    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'db_host',
        'db_name',
        'db_user',
        'db_pass',
    ];
    protected $hidden = ['db_pass'];

    // Accesor y mutador para encriptar y desencriptar la contraseña
    public function setDbPassAttribute($value)
    {
        $this->attributes['db_pass'] = Crypt::encryptString($value); // Encripta la contraseña
    }

   
    public function getDbPassAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return null;
        }
    }
    public function users()
    {
         return $this->belongsToMany(User::class, 'tenant_user', 'tenant_id', 'user_id')
                    ->select('tenants.id', 'tenants.name', 'tenants.db_name', 'tenant_user.user_id', 'tenant_user.tenant_id');
    }
    public function getConnectionConfig()
    {
        return [
            'driver' => 'pgsql', // o 'mysql'
            'host' => $this->db_host,
            'database' => $this->db_name,
            'username' => $this->db_user,
            'password' => $this->db_pass,
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
        ];
    }
}