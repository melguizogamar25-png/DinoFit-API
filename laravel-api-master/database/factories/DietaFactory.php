<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class DietaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'nombre' => fake()->word(),
            'observaciones' => fake()->text(),
            'kcal_objetivo' => fake()->randomFloat(2, 0, 9999.99),
        ];
    }
}
