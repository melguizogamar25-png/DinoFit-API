<?php

namespace Database\Factories;

use App\Models\;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'entrenador_id' => ::factory(),
            'fecha_nacimiento' => fake()->date(),
            'genero' => fake()->word(),
            'dni' => fake()->word(),
            'direccion' => fake()->word(),
            'codigo_postal' => fake()->word(),
            'altura' => fake()->randomFloat(2, 0, 999.99),
            'nivel_actividad' => fake()->word(),
            'tarifa' => fake()->randomFloat(2, 0, 999999.99),
            'metodo_pago' => fake()->word(),
        ];
    }
}
