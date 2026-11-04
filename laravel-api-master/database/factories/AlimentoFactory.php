<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AlimentoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'kcal' => fake()->randomFloat(2, 0, 9999.99),
            'proteinas' => fake()->randomFloat(2, 0, 999.99),
            'carbohidratos' => fake()->randomFloat(2, 0, 999.99),
            'grasas' => fake()->randomFloat(2, 0, 999.99),
        ];
    }
}
