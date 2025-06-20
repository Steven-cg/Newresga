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
            $table->timestamp('fecha_crea')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('usu_crea')->nullable();

            $table->string('tipo', 10);

            $table->unsignedBigInteger('vehiculo_id');
            $table->unsignedBigInteger('chofer_id');
            $table->unsignedBigInteger('ruta_id');
            $table->string('guias', 300)->nullable(); // Varias guías en string
            $table->string('observaciones', 300)->nullable();

            // Claves foráneas
            $table->foreign('vehiculo_id')->references('id')->on('logistica.vehiculos');
            $table->foreign('chofer_id')->references('id')->on('maestros.personas');
            $table->foreign('ruta_id')->references('id')->on('logistica.rutas');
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
