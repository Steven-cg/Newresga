<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('logistica.vehiculos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('placa', 10)->unique();
            $table->string('marca', 30);
            $table->string('modelo', 30)->nullable();
            $table->string('anio', 4)->nullable();
            $table->string('tipo', 20);
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->string('observaciones', 100)->nullable();
            $table->timestamp('fecha_crea')->nullable();
            $table->unsignedBigInteger('usu_crea')->nullable();
            $table->timestamp('fecha_modi')->nullable();
            $table->unsignedBigInteger('usu_modi')->nullable();
            $table->softDeletes(); // Para borrado lógico
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistica.vehiculos');
    }
};
