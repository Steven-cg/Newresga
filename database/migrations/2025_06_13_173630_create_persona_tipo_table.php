<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonaTipoTable extends Migration
{
    public function up()
    {
       Schema::create('maestros.persona_tipo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('persona_id');
            $table->string('tipo', 30); // cliente, proveedor, conductor, etc.

            // Específicos
            $table->string('licencia')->nullable();
            $table->date('fecha_vencimiento_licencia')->nullable();
            $table->decimal('limite_credito', 12, 2)->nullable();

            // Auditoría
            $table->unsignedBigInteger('usu_crea')->nullable();
            $table->unsignedBigInteger('usu_modi')->nullable();
            $table->timestamp('fecha_crea')->nullable();
            $table->timestamp('fecha_modi')->nullable();

            $table->timestamps();

            $table->foreign('persona_id')->references('id')->on('maestros.personas')->onDelete('cascade');
            $table->foreign('usu_crea')->references('id')->on('users')->onDelete('set null');
            $table->foreign('usu_modi')->references('id')->on('users')->onDelete('set null');
            $table->unique(['persona_id', 'tipo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('maestros.persona_tipo');
    }
}
