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
        Schema::table('unites_production', function (Blueprint $table) {
            $table->unsignedInteger('capacite')->nullable()->after('type');

            $table->text('description')->nullable()->after('capacite');

            $table->unique(
                ['id_exploitation', 'nom'],
                'unites_production_exploitation_nom_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('unites_production', function (Blueprint $table) {
            $table->dropUnique('unites_production_exploitation_nom_unique');

            $table->dropColumn(['capacite', 'description']);
        });
    }
};
