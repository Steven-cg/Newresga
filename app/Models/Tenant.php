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
        'db_driver',
        'db_host',
        'db_port',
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
        $config = [
            'driver'    => $this->db_driver,
            'host' => $this->db_host,
            'database' => $this->db_name,
            'username' => $this->db_user,
            'password' => $this->db_pass,
            'charset' => 'utf8',
            'prefix' => '',
        ];
        if ($this->db_driver === 'mysql') {
            $config['collation'] = 'utf8_unicode_ci';
            $config['port'] = $this->db_port ?? 3306;
        }
        if ($this->db_driver === 'pgsql') {
            $config['schema'] = 'maestros,public,logistica,auditoria'; 
            $config['port'] = $this->db_port ?? 5432;
        }
        if ($this->db_driver === 'sqlsrv') {
            $config['port'] = $this->db_port ?? 1433;
        }
        \Log::info('Tenant config:', $config);
        return $config;
    }
    public function registerAsDatabaseConnection($connectionName = null)
    {
        $connectionName = $connectionName ?? 'tenant_' . $this->id;
        config(['database.connections.' . $connectionName => $this->getConnectionConfig()]);
        return $connectionName;
    }
}