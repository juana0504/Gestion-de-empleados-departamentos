<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Departamentos;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Departamentos>
 */
class DepartamentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Recursos Humanos',
                'Tecnología',
                'Finanzas',
                'Ventas',
                'Marketing'
            ]),
            'descripcion' => fake()->sentence(),
            'estado' => fake()->randomElement(['Activo', 'Inactivo'])
        
        ];
    }
}
