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
         Schema::table('user_process_permission', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->default(1)->after('id'); // Cambia el default si lo necesitas
            $table->unsignedBigInteger('usu_crea')->nullable()->after('allowed');
            $table->timestamp('fecha_crea')->default(DB::raw('CURRENT_TIMESTAMP'))->after('usu_crea');
            $table->unsignedBigInteger('usu_modi')->nullable()->after('fecha_crea');
            $table->timestamp('fecha_modi')->nullable()->after('usu_modi');

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('usu_crea')->references('id')->on('users')->onDelete('set null');
            $table->foreign('usu_modi')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('user_process_permission', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['usu_crea']);
            $table->dropForeign(['usu_modi']);
            $table->dropColumn(['tenant_id', 'usu_crea', 'fecha_crea', 'usu_modi', 'fecha_modi']);
        });
    }
};
