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
         Schema::create('auditoria.bitacoras', function (Blueprint $table) {
            $table->id();
            $table->char('tipo', 1); // I/S
            $table->string('vehiculo_tipo', 15); // 'Camión' o 'Tráiler'
            $table->unsignedBigInteger('vehiculo_id')->nullable();
            $table->string('camion', 30)->nullable(); // código/camión texto
            $table->unsignedBigInteger('chofer_id');
            $table->unsignedBigInteger('ruta_id');
            $table->unsignedBigInteger('planta_id');
            $table->json('guias'); // puedes usar string si prefieres
            $table->text('observaciones')->nullable();
            $table->integer('viaje'); // N° de viaje de ese día por camión/tráiler
            $table->date('fecha'); // Día del movimiento
            $table->timestamp('fecha_crea')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('usu_crea')->nullable();
            // Indexes y claves foráneas
            $table->foreign('vehiculo_id')->references('id')->on('auditoria.vehiculos');
            $table->foreign('chofer_id')->references('id')->on('maestros.personas');
            $table->foreign('ruta_id')->references('id')->on('logistica.rutas');
            $table->foreign('planta_id')->references('id')->on('maestros.plantas');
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
