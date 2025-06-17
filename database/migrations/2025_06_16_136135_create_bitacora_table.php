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
        
    
        Schema::create('auditoria.bitacoras', function (Blueprint $table) {
            $table->id();

            // Auditoría
            $table->unsignedBigInteger('usu_crea')->nullable();
            $table->unsignedBigInteger('usu_modi')->nullable();
            $table->timestamp('fecha_crea')->nullable();
            $table->timestamp('fecha_modi')->nullable();

            // Relación con planta (si aplica)
            $table->unsignedBigInteger('planta_id')->nullable();

            // Relación con vehículo y persona (conductor)
            $table->unsignedBigInteger('vehiculo_id')->nullable();
            $table->unsignedBigInteger('conductor_id')->nullable(); // persona_id

            // Secuencial (puedes usar un string si lo requieres)
            $table->string('secuencial', 40)->nullable();

            // Descripción, observaciones y foto (guarda solo la URL/Path)
            $table->text('descripcion')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('foto')->nullable(); // Ruta/URL de la foto

            $table->timestamps();

            // FOREIGN KEYS
            $table->foreign('usu_crea')->references('id')->on('users')->onDelete('set null');
            $table->foreign('usu_modi')->references('id')->on('users')->onDelete('set null');
            $table->foreign('planta_id')->references('id')->on('maestros.plantas')->onDelete('set null');
            $table->foreign('vehiculo_id')->references('id')->on('maestros.vehiculos')->onDelete('set null');
            $table->foreign('conductor_id')->references('id')->on('maestros.personas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditoria.bitacoras');
    }
};
