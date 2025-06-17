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
        Schema::create('maestros.vehiculos', function (Blueprint $table) {
            $table->id();
            $table->string('placa', 20)->unique();
            $table->string('codigo', 30)->nullable();    // Código interno si aplica
            $table->string('tipo', 30);                  // 'camion', 'trailer', 'mula', etc
            $table->boolean('propio')->default(true);    // true = propio, false = externo
            $table->string('marca', 30)->nullable();
            $table->string('modelo', 30)->nullable();
            $table->string('color', 30)->nullable();

            // Auditoría
            $table->unsignedBigInteger('usu_crea')->nullable();
            $table->unsignedBigInteger('usu_modi')->nullable();
            $table->timestamp('fecha_crea')->nullable();
            $table->timestamp('fecha_modi')->nullable();

            $table->timestamps();

            $table->foreign('usu_crea')->references('id')->on('users')->onDelete('set null');
            $table->foreign('usu_modi')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maestros.vehiculos');
    }
};
