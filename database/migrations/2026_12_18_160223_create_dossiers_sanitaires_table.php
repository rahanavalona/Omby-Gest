<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossiers_sanitaires', function (Blueprint $table) {
            $table->id('id_dossier_sanitaire');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->cascadeOnDelete();

            $table->foreignId('id_bovin')
                ->constrained('bovins', 'id_bovin')
                ->cascadeOnDelete();

            $table->date('date_consultation');

            // Données médicales protégées par AES-256-GCM.
            $table->longText('donnees_chiffrees');

            $table->timestamps();

            $table->index(
                ['id_exploitation', 'id_bovin', 'date_consultation'],
                'dossiers_sanitaires_recherche_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossiers_sanitaires');
    }
};