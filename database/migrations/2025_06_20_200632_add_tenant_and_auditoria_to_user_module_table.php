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
          Schema::table('user_module', function (Blueprint $table) {
           $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('cascade');

            // Auditoría
            $table->unsignedBigInteger('usu_crea')->nullable()->after('tenant_id');
            $table->unsignedBigInteger('usu_modi')->nullable()->after('usu_crea');
            $table->timestamp('fecha_crea')->nullable()->after('usu_modi');
            $table->timestamp('fecha_modi')->nullable()->after('fecha_crea');

            // Si quieres claves foráneas para usu_crea y usu_modi:
            $table->foreign('usu_crea')->references('id')->on('users')->nullOnDelete();
            $table->foreign('usu_modi')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_module', function (Blueprint $table) {
            //
        });
    }
};
