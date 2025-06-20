<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log.vehiculos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehiculo_id');
            $table->string('codigo', 10);
            $table->string('placa', 10);
            $table->string('marca', 30);
            $table->string('modelo', 30)->nullable();
            $table->string('anio', 4)->nullable();
            $table->string('tipo', 20);
            $table->enum('estado', ['Activo', 'Inactivo']);
            $table->string('observaciones', 100)->nullable();
            $table->timestamp('fecha_cambio')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('usu_cambio')->nullable();
            $table->string('accion', 20); // 'Creación', 'Actualización', 'Eliminación'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log.vehiculos');
    }
};
