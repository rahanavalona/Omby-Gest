
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id('id_stock');

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->cascadeOnDelete();

            $table->foreignId('id_intrant')
                ->constrained('intrants', 'id_intrant')
                ->cascadeOnDelete();

            $table->decimal('quantite', 12, 3)->default(0);
            $table->decimal('seuil_alerte', 12, 3)->default(0);

            $table->timestamps();

            $table->unique(['id_exploitation', 'id_intrant']);
            $table->index(['id_exploitation', 'quantite']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};

