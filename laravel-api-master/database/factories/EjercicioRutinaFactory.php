<?php

namespace Database\Factories;

use App\Models\;
use App\Models\Rutina;
use Illuminate\Database\Eloquent\Factories\Factory;

class EjercicioRutinaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'rutina_id' => Rutina::factory(),
            'ejercicio_id' => ::factory(),
            'dia' => fake()->word(),
            'series' => fake()->numberBetween(-10000, 10000),
            'repeticiones' => fake()->numberBetween(-10000, 10000),
            'peso_objetivo' => fake()->randomFloat(2, 0, 999.99),
            'descanso' => fake()->word(),
        ];
    }
}
