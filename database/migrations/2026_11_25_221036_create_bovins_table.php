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
        Schema::create('bovins', function (Blueprint $table) {
            $table->id('id_bovin');

            $table->foreignId('id_exploitation')
                -> constrained('exploitations','id_exploitation')
                ->cascadeOnDelete();
            
            $table->foreignId('id_race')
                -> nullable()
                ->constrained('races','id_race')
                ->nullOnDelete();
            $table->enum('origine', ['NE_EXPLOITATION','ACHETE'])
                ->default('NE_EXPLOITATION');

            $table->foreignId('id_mere')
                ->nullable()
                ->constrained('bovins', 'id_bovin')
                ->restrictOnDelete();
            $table->foreignId('id_pere')
                ->nullable()
                ->constrained('bovins', 'id_bovin')
                ->restrictOnDelete();
            $table->string('numero_identification',50);
            $table->string('nom',100)->nullable();

            $table->enum('sexe',['MALE','FEMELLE']);

            $table->date('date_naissance')->nullable();
            $table->string('robe',100)->nullable();
            $table->timestamps();
            $table->enum('statut', [
                'ACTIF',
                'MALADE',
                'DECEDE',
                'VENDU'
            ])->default('ACTIF');

            $table->string('photo')->nullable();

            $table->timestamps();

            $table->unique([
                'id_exploitation',
                'numero_identification'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bovins');
    }
};
