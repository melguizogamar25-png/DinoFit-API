<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class FotoProgresoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'fecha' => fake()->date(),
            'semana' => fake()->numberBetween(-10000, 10000),
            'url' => fake()->url(),
        ];
    }
}
