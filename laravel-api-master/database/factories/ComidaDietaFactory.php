<?php

namespace Database\Factories;

use App\Models\;
use App\Models\Dieta;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComidaDietaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'dieta_id' => Dieta::factory(),
            'alimento_id' => ::factory(),
            'dia' => fake()->word(),
            'tipo_comida' => fake()->word(),
            'cantidad' => fake()->randomFloat(2, 0, 9999.99),
        ];
    }
}
