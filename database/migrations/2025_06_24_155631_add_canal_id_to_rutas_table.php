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
         Schema::table('logistica.rutas', function (Blueprint $table) {
            $table->unsignedBigInteger('canal_id')->nullable()->after('observaciones');
            $table->foreign('canal_id')->references('id')->on('ventas.canales')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logistica.rutas', function (Blueprint $table) {
            $table->dropForeign(['canal_id']);
            $table->dropColumn('canal_id');
        });
    }
};
