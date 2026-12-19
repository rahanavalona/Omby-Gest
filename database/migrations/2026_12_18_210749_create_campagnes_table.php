<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campagnes', function (Blueprint $table) {
            $table->id('id_campagne');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->restrictOnDelete();

            $table->string('nom', 150);
            $table->text('description')->nullable();
            $table->text('objectif')->nullable();

            $table->date('date_debut');
            $table->date('date_fin')->nullable();

            $table->enum('statut', [
                'PLANIFIEE',
                'EN_COURS',
                'TERMINEE',
                'ANNULEE',
            ])->default('PLANIFIEE');

            $table->timestamps();

            $table->index(['id_exploitation', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campagnes');
    }
};