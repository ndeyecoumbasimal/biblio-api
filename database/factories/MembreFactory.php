<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MembreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom'       => fake()->name(),
            'email'     => fake()->unique()->safeEmail(),
            'matricule' => fake()->unique()->bothify('MAT####'),
        ];
    }
}