
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id('id_vaccination');

            $table->foreignId('id_bovin')
                ->constrained('bovins', 'id_bovin')
                ->restrictOnDelete();

            $table->foreignId('id_vaccin')
                ->constrained('vaccins', 'id_vaccin')
                ->restrictOnDelete();

            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();

            $table->date('date_vaccination');
            $table->string('dose', 50)->nullable();
            $table->string('numero_lot', 100)->nullable();
            $table->date('date_prochain_rappel')->nullable();
            $table->text('observation')->nullable();

            $table->timestamps();

            $table->index(['id_bovin', 'date_vaccination']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
