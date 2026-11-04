<?php

namespace Database\Factories;

use App\Models\;
use App\Models\RegistroDiario;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistroComidaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'registro_diario_id' => RegistroDiario::factory(),
            'comida_dieta_id' => ::factory(),
            'completada' => fake()->boolean(),
        ];
    }
}
