
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bovins', function (Blueprint $table) {
            $table->id('id_bovin');

            // Exploitation à laquelle appartient le bovin
            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->cascadeOnDelete();

            // Race du bovin
            $table->foreignId('id_race')
                ->nullable()
                ->constrained('races', 'id_race')
                ->nullOnDelete();

            // Origine du bovin
            $table->enum('origine', [
                'NE_EXPLOITATION',
                'ACHETE'
            ])->default('NE_EXPLOITATION');

            // Généalogie
            $table->foreignId('id_mere')
                ->nullable()
                ->constrained('bovins', 'id_bovin')
                ->restrictOnDelete();

            $table->foreignId('id_pere')
                ->nullable()
                ->constrained('bovins', 'id_bovin')
                ->restrictOnDelete();

            // Informations générales
            $table->string('numero_identification', 50);
            $table->string('nom', 100)->nullable();
            $table->enum('sexe', ['MALE', 'FEMELLE']);
            $table->date('date_naissance')->nullable();
            $table->string('robe', 100)->nullable();
            $table->string('photo')->nullable();

            // État du bovin
            $table->enum('statut', [
                'ACTIF',
                'MALADE',
                'DECEDE',
                'VENDU'
            ])->default('ACTIF');

            $table->timestamps();

            // Un numéro d'identification unique par exploitation
            $table->unique([
                'id_exploitation',
                'numero_identification'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bovins');
    }
};
