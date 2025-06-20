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
        Schema::create('logistica.rutas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 12)->unique(); // Código interno, puede ser generado
            $table->string('descripcion', 100);
            $table->string('ciudad', 60);
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->string('observaciones', 200)->nullable();

            // Auditoría
            $table->timestamp('fecha_crea')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('usu_crea')->nullable();
            $table->timestamp('fecha_modi')->nullable();
            $table->unsignedBigInteger('usu_modi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('logistica.rutas');
    }
};
