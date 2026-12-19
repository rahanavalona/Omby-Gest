<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories_financieres', function (Blueprint $table) {
            $table->id('id_categorie_financiere');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->restrictOnDelete();

            $table->string('nom', 100);

            $table->enum('type', [
                'DEPENSE',
                'RECETTE',
            ]);

            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->unique([
                'id_exploitation',
                'nom',
                'type',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories_financieres');
    }
};