<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Empleados>
 */
class EmpleadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellido' =>fake()->lastName(),
            'correo' =>fake()->unique()->safeEmail(),
            'telefono' =>fake()->phoneNumber(),
            'cargo' =>fake()->randomElement(['Gerente_General', 'Jefe_de_Recursos_Humanos', 'Desarrollador_de_Software', 'Contador', 'Analista_de_Marketing', 'Asistente_Administrativo', 'Soporte_Técnico', 'Coordinador_de_Operaciones']),
            'salario' =>fake()->numberBertween(1200000, 4000000),
            'departamento_id' =>fake()->numerify('###'),
            'estado' => fake()->randomElement(['Activo', 'Inactivo'])
        ];
    }
}
