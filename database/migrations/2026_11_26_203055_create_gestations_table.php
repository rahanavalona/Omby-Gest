
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gestations', function (Blueprint $table) {
            $table->id('id_gestation');

            $table->foreignId('id_reproduction')
                ->unique()
                ->constrained('reproductions', 'id_reproduction')
                ->restrictOnDelete();

            $table->date('date_confirmation');
            $table->date('date_prevue_velage')->nullable();
            $table->date('date_fin')->nullable();

            $table->enum('statut', [
                'EN_COURS',
                'TERMINEE',
                'AVORTEE'
            ])->default('EN_COURS');

            $table->text('observation')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gestations');
    }
};
