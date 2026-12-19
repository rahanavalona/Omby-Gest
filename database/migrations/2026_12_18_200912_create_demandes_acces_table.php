
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_acces', function (Blueprint $table) {
            $table->id('id_demande');

            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->cascadeOnDelete();

            $table->foreignId('id_exploitation')
                ->constrained('exploitations', 'id_exploitation')
                ->cascadeOnDelete();

            $table->enum('statut', [
                'EN_ATTENTE',
                'ACCEPTEE',
                'REFUSEE',
            ])->default('EN_ATTENTE');

            $table->enum('role_attribue', [
                'RESPONSABLE',
                'AGENT',
            ])->nullable();

            $table->foreignId('traite_par')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();

            $table->timestamp('date_demande')->useCurrent();
            $table->timestamp('date_traitement')->nullable();

            $table->timestamps();

            $table->index(['id_exploitation', 'statut']);
            $table->index(['id_user', 'id_exploitation', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_acces');
    }
};
