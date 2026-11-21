<?php

namespace App\Services;

use App\Exceptions\RegleMetierException;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Membre;
use Illuminate\Support\Facades\DB;

class EmpruntService
{
    public function emprunter(int $livreId, int $membreId): Emprunt
    {
        return DB::transaction(function () use ($livreId, $membreId) {
            // lockForUpdate : bloque la ligne du livre pendant la transaction,
            // pour que deux emprunts simultanés ne prennent pas le même dernier exemplaire
            $livre = Livre::lockForUpdate()->findOrFail($livreId);
            $membre = Membre::findOrFail($membreId);

            // Règle 4 : un membre avec un emprunt en retard ne peut plus emprunter
            $enRetard = $membre->emprunts()
                ->whereNull('rendu_le')
                ->whereDate('retour_prevu', '<', today())
                ->exists();

            if ($enRetard) {
                throw new RegleMetierException(
                    'Le membre a un emprunt en retard.',
                    'membre_en_retard'
                );
            }

            // Règle 3 : maximum 3 emprunts en cours
            $enCours = $membre->emprunts()->whereNull('rendu_le')->count();

            if ($enCours >= 3) {
                throw new RegleMetierException(
                    'Limite de 3 emprunts en cours atteinte.',
                    'limite_atteinte'
                );
            }

            // Règle 2 : il faut qu'il reste un exemplaire disponible
            if ($livre->disponibles < 1) {
                throw new RegleMetierException(
                    "Plus d'exemplaire disponible pour ce livre.",
                    'livre_indisponible'
                );
            }

            // Tout est bon : on enlève un exemplaire et on crée l'emprunt
            $livre->decrement('disponibles');

            // Règle 5 : un emprunt dure 14 jours
            return Emprunt::create([
                'livre_id'     => $livre->id,
                'membre_id'    => $membre->id,
                'emprunte_le'  => today(),
                'retour_prevu' => today()->addDays(14),
            ]);
        });
    }

    public function rendre(Emprunt $emprunt): Emprunt
    {
        return DB::transaction(function () use ($emprunt) {
            // On relit l'emprunt en le verrouillant, pour éviter un double retour simultané
            $emprunt = Emprunt::lockForUpdate()->findOrFail($emprunt->id);

            // Règle 5 : un livre ne peut être rendu qu'une fois
            if ($emprunt->rendu_le !== null) {
                throw new RegleMetierException(
                    'Cet emprunt a déjà été rendu.',
                    'deja_rendu'
                );
            }

            $emprunt->update(['rendu_le' => today()]);

            // L'exemplaire redevient disponible
            Livre::whereKey($emprunt->livre_id)->increment('disponibles');

            return $emprunt;
        });
    }
}