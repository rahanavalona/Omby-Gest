
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccins', function (Blueprint $table) {
            $table->id('id_vaccin');

            $table->string('nom', 150);
            $table->string('maladie_cible', 150);
            $table->text('description')->nullable();
            $table->string('laboratoire', 150)->nullable();

            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->unique(['nom', 'maladie_cible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccins');
    }
};
