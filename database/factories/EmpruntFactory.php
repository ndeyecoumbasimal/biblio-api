<?php

namespace Database\Factories;

use App\Models\Livre;
use App\Models\Membre;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmpruntFactory extends Factory
{
    public function definition(): array
    {
        return [
            'livre_id'     => Livre::factory(),
            'membre_id'    => Membre::factory(),
            'emprunte_le'  => today(),
            'retour_prevu' => today()->addDays(14),
            'rendu_le'     => null,
        ];
    }

    // Emprunt en retard de 6 jours
    public function enRetard(): static
    {
        return $this->state(fn () => [
            'emprunte_le'  => today()->subDays(20),
            'retour_prevu' => today()->subDays(6),
        ]);
    }

    // Emprunt déjà rendu
    public function rendu(): static
    {
        return $this->state(fn () => ['rendu_le' => today()]);
    }
}