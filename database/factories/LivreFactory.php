<?php

namespace Database\Factories;

use App\Models\Auteur;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'auteur_id'   => Auteur::factory(),
            'titre'       => fake()->sentence(3),
            'isbn'        => fake()->unique()->isbn13(),
            'annee'       => fake()->numberBetween(1900, 2020),
            'exemplaires' => 3,
            'disponibles' => 3,
        ];
    }

    // Un livre dont tous les exemplaires sont empruntés
    public function indisponible(): static
    {
        return $this->state(fn () => ['disponibles' => 0]);
    }
}