<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSlugToModulesAndAreasAndProcesses extends Migration
{
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('name');
        });

        Schema::table('functional_areas', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('name');
        });

        Schema::table('processes', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('functional_areas', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('processes', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
}