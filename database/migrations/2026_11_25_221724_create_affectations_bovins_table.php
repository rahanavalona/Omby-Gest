
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations_bovins', function (Blueprint $table) {
            $table->id('id_affectation_bovin');

            $table->foreignId('id_bovin')
                ->constrained('bovins', 'id_bovin')
                ->cascadeOnDelete();

            $table->foreignId('id_unite_production')
                ->constrained('unites_production', 'id_unite_production')
                ->restrictOnDelete();

            $table->date('date_debut');
            $table->date('date_fin')->nullable();

            $table->string('motif', 255)->nullable();
            $table->text('observation')->nullable();

            $table->timestamps();

            $table->index(['id_bovin', 'date_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations_bovins');
    }
};
