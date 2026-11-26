
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('velages', function (Blueprint $table) {
            $table->id('id_velage');

            $table->foreignId('id_gestation')
                ->unique()
                ->constrained('gestations', 'id_gestation')
                ->restrictOnDelete();

            $table->date('date_velage');

            $table->unsignedTinyInteger('nombre_veaux')->default(1);

            $table->enum('type_velage', [
                'NORMAL',
                'DIFFICILE',
                'CESARIENNE'
            ])->default('NORMAL');

            $table->text('observation')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('velages');
    }
};
