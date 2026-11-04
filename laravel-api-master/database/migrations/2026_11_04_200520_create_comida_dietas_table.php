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
        Schema::create('comida_dietas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dieta_id');
            $table->foreignId('alimento_id');
            $table->string('dia');
            $table->string('tipo_comida');
            $table->decimal('cantidad', 6, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comida_dietas');
    }
};
