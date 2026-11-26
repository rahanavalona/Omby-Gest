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
        Schema::create('reproductions', function (Blueprint $table) {
            $table->id('id_reproduction');
            $table->foreignId('id_femelle')
                ->constrained('bovins','id_bovin')
                ->restrictOnDelete();
            
            $table->foreignId('id_male')
                ->nullable()
                ->constrained('bovins', 'id_bovin')
                ->nullOnDelete();

            $table->date('date_reproduction');

            $table->enum('mode_reproduction', [
                'NATURELLE',
                'INSEMINATION_ARTIFICIELLE'
            ]);

            $table->text('observation')->nullable();

            $table->timestamps();
            $table->index(['id_femelle', 'date_reproduction']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reproductions');
    }
};
