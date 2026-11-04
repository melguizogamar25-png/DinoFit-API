<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EjercicioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'grupo_muscular' => fake()->word(),
        ];
    }
}
