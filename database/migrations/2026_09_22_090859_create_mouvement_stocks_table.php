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
        Schema::create('mouvement_stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lot_id')
                  ->constrained('lots')
                  ->onDelete('cascade');

            $table->enum('type', ['ENTREE', 'SORTIE']);
            $table->unsignedInteger('quantite');
            $table->date('date_mouvement');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvement_stocks');
    }
};
