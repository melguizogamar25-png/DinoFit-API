<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicionCorporalFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'fecha' => fake()->date(),
            'peso' => fake()->randomFloat(2, 0, 999.99),
            'porcentaje_grasa' => fake()->randomFloat(2, 0, 99.99),
            'masa_muscular' => fake()->randomFloat(2, 0, 999.99),
        ];
    }
}
