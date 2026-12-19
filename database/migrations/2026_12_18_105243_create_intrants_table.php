
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intrants', function (Blueprint $table) {
            $table->id('id_intrant');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->cascadeOnDelete();

            $table->string('nom', 150);
            $table->string('categorie', 100);
            $table->string('unite_mesure', 30);
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->unique(['id_exploitation', 'nom']);
            $table->index(['id_exploitation', 'categorie']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intrants');
    }
};

