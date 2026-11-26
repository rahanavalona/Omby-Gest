
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productions_lait', function (Blueprint $table) {
            $table->id('id_production_lait');

            $table->foreignId('id_bovin')
                ->constrained('bovins', 'id_bovin')
                ->restrictOnDelete();

            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();

            $table->date('date_production');

            $table->enum('periode', [
                'MATIN',
                'MIDI',
                'SOIR'
            ]);

            $table->decimal('quantite_litres', 8, 2);

            $table->text('observation')->nullable();

            $table->timestamps();

            $table->unique([
                'id_bovin',
                'date_production',
                'periode'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions_lait');
    }
};
