<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comidas_dieta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dieta_id')->constrained('dietas')->cascadeOnDelete();
            $table->foreignId('alimento_id')->constrained('alimentos')->cascadeOnDelete();
            $table->string('dia');
            $table->string('tipo_comida');
            $table->decimal('cantidad', 6, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comidas_dieta');
    }
};
