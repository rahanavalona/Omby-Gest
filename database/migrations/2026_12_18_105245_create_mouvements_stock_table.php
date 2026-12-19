
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id('id_mouvement');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->cascadeOnDelete();

            $table->foreignId('id_stock')
                ->constrained('stocks', 'id_stock')
                ->cascadeOnDelete();

            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();

            $table->enum('type_mouvement', [
                'ENTREE',
                'SORTIE',
                'AJUSTEMENT'
            ]);

            $table->decimal('quantite', 12, 3);
            $table->string('motif', 255);
            $table->dateTime('date_mouvement');

            $table->timestamps();

            $table->index(['id_exploitation', 'date_mouvement']);
            $table->index(['id_stock', 'type_mouvement']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};


