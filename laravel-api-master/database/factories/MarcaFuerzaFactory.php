<?php

namespace Database\Factories;

use App\Models\;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarcaFuerzaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'ejercicio_id' => ::factory(),
            'fecha' => fake()->date(),
            'peso' => fake()->randomFloat(2, 0, 999.99),
        ];
    }
}
