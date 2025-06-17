<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonasTable extends Migration
{
    public function up()
    {
       Schema::create('maestros.personas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido')->nullable();
            $table->string('cedula', 30)->nullable()->unique();
            $table->string('telefono', 30)->nullable();
            $table->string('email')->nullable()->unique();
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->text('observaciones')->nullable();
            $table->string('foto')->nullable(); // Ruta/URL foto

            // Auditoría
            $table->unsignedBigInteger('usu_crea')->nullable(); 
            $table->unsignedBigInteger('usu_modi')->nullable(); 
            $table->timestamp('fecha_crea')->nullable(); 
            $table->timestamp('fecha_modi')->nullable(); 
            
            $table->timestamps(); 

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('usu_crea')->references('id')->on('users')->onDelete('set null');
            $table->foreign('usu_modi')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('maestros.personas');
    }
}