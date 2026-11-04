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
        Schema::create('ejercicio_rutinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rutina_id');
            $table->foreignId('ejercicio_id');
            $table->string('dia');
            $table->integer('series');
            $table->integer('repeticiones');
            $table->decimal('peso_objetivo', 5, 2);
            $table->string('descanso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ejercicio_rutinas');
    }
};
