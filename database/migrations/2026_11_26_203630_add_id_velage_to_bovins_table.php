
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bovins', function (Blueprint $table) {
            $table->foreignId('id_velage')
                ->nullable()
                ->after('id_pere')
                ->constrained('velages', 'id_velage')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bovins', function (Blueprint $table) {
            $table->dropForeign(['id_velage']);
            $table->dropColumn('id_velage');
        });
    }
};
