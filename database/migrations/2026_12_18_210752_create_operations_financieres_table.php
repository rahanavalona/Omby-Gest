<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operations_financieres', function (Blueprint $table) {
            $table->id('id_operation_financiere');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->restrictOnDelete();

            $table->foreignId('id_categorie_financiere')
                ->constrained('categories_financieres', 'id_categorie_financiere')
                ->restrictOnDelete();

            $table->foreignId('id_campagne')
                ->nullable()
                ->constrained('campagnes', 'id_campagne')
                ->restrictOnDelete();

            $table->foreignId('id_cycle_production')
                ->nullable()
                ->constrained('cycles_production', 'id_cycle_production')
                ->restrictOnDelete();

            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();

            $table->enum('type', [
                'DEPENSE',
                'RECETTE',
            ]);

            $table->string('libelle', 180);
            $table->decimal('montant', 14, 2);
            $table->date('date_operation');

            $table->string('mode_paiement', 40)->nullable();
            $table->string('reference', 100)->nullable();
            $table->text('observation')->nullable();

            $table->timestamps();

            $table->index(['id_exploitation', 'date_operation']);
            $table->index('id_campagne');
            $table->index('id_cycle_production');
            $table->index('id_categorie_financiere');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations_financieres');
    }
};