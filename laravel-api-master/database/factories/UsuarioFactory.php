<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'email' => fake()->safeEmail(),
            'contrasena' => fake()->word(),
            'rol' => fake()->word(),
            'telefono' => fake()->word(),
        ];
    }
}
