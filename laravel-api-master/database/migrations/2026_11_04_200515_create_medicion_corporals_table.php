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
        Schema::create('medicion_corporals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id');
            $table->date('fecha');
            $table->decimal('peso', 5, 2);
            $table->decimal('porcentaje_grasa', 4, 2);
            $table->decimal('masa_muscular', 5, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicion_corporals');
    }
};
