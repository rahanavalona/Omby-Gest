<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cycles_production', function (Blueprint $table) {
            $table->id('id_cycle_production');

            $table->foreignId('id_campagne')
                ->constrained('campagnes', 'id_campagne')
                ->restrictOnDelete();

            $table->string('nom', 150);

            $table->enum('type_production', [
                'LAIT',
                'REPRODUCTION',
                'ENGRAISSEMENT',
                'ELEVAGE',
                'AUTRE',
            ])->default('AUTRE');

            $table->text('description')->nullable();

            $table->date('date_debut');
            $table->date('date_fin')->nullable();

            $table->enum('statut', [
                'PLANIFIEE',
                'EN_COURS',
                'TERMINEE',
                'ANNULEE',
            ])->default('PLANIFIEE');

            $table->timestamps();

            $table->index(['id_campagne', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cycles_production');
    }
};