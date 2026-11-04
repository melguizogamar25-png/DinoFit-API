<?php

namespace Database\Factories;

use App\Models\;
use App\Models\RegistroDiario;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistroEjercicioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'registro_diario_id' => RegistroDiario::factory(),
            'ejercicio_rutina_id' => ::factory(),
            'series_completadas' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
