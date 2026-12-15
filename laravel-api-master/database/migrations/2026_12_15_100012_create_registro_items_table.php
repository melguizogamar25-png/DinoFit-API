<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registro_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registro_diario_id')->constrained('registros_diarios')->cascadeOnDelete();
            $table->foreignId('ejercicio_rutina_id')->nullable()->constrained('ejercicios_rutina')->nullOnDelete();
            $table->foreignId('comida_dieta_id')->nullable()->constrained('comidas_dieta')->nullOnDelete();
            $table->unsignedInteger('series_completada')->nullable();
            $table->boolean('completado')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_items');
    }
};
