<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class MensajeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'contenido' => fake()->text(),
            'fecha_envio' => fake()->dateTime(),
            'leido' => fake()->boolean(),
            'de_entrenador' => fake()->boolean(),
        ];
    }
}
