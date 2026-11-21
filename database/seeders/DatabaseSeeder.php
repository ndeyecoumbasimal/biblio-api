<?php

namespace Database\Seeders;

use App\Models\Auteur;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Membre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Les auteurs (l'ordre compte : auteur 1 = Kane, etc.)
        $auteurs = [
            ['nom' => 'Cheikh Hamidou Kane',     'pays' => 'Sénégal'],
            ['nom' => 'Mariama Bâ',              'pays' => 'Sénégal'],
            ['nom' => 'Ousmane Sembène',         'pays' => 'Sénégal'],
            ['nom' => 'Aminata Sow Fall',        'pays' => 'Sénégal'],
            ['nom' => 'Léopold Sédar Senghor',   'pays' => 'Sénégal'],
            ['nom' => 'Boubacar Boris Diop',     'pays' => 'Sénégal'],
        ];

        foreach ($auteurs as $auteur) {
            Auteur::create($auteur);
        }

        // 2. Les livres (disponibles = exemplaires au départ)
        $livres = [
            ['auteur_id' => 1, 'titre' => "L'Aventure ambiguë",             'isbn' => '978-2-0000-0001-1', 'annee' => 1961, 'exemplaires' => 3],
            ['auteur_id' => 2, 'titre' => 'Une si longue lettre',           'isbn' => '978-2-0000-0002-8', 'annee' => 1979, 'exemplaires' => 4],
            ['auteur_id' => 3, 'titre' => 'Les Bouts de bois de Dieu',      'isbn' => '978-2-0000-0003-5', 'annee' => 1960, 'exemplaires' => 2],
            ['auteur_id' => 4, 'titre' => 'La Grève des bàttu',             'isbn' => '978-2-0000-0004-2', 'annee' => 1979, 'exemplaires' => 2],
            ['auteur_id' => 5, 'titre' => "Chants d'ombre",                 'isbn' => '978-2-0000-0005-9', 'annee' => 1945, 'exemplaires' => 1],
            ['auteur_id' => 6, 'titre' => 'Murambi, le livre des ossements', 'isbn' => '978-2-0000-0006-6', 'annee' => 2000, 'exemplaires' => 2],
        ];

        foreach ($livres as $livre) {
            // forceCreate : "disponibles" n'est pas dans $fillable, on le force ici
            Livre::forceCreate($livre + ['disponibles' => $livre['exemplaires']]);
        }

        // 3. Les 10 membres (le membre 1 = Awa Diop)
        $membres = [
            'Awa Diop', 'Moussa Ndiaye', 'Fatou Sarr', 'Ibrahima Fall', 'Khady Ba',
            'Cheikh Sy', 'Aminata Gueye', 'Mamadou Sow', 'Ndeye Faye', 'Abdou Thiam',
        ];

        foreach ($membres as $i => $nom) {
            Membre::create([
                'nom'       => $nom,
                'email'     => 'membre' . ($i + 1) . '@univ.sn',
                'matricule' => 'MAT' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
            ]);
        }

        // 4. Les 4 emprunts
        $emprunts = [
            // membre 1 -> livre 1 (emprunt normal)
            ['membre_id' => 1, 'livre_id' => 1, 'emprunte_le' => today(),           'retour_prevu' => today()->addDays(14)],
            // membre 2 -> livre 2
            ['membre_id' => 2, 'livre_id' => 2, 'emprunte_le' => today(),           'retour_prevu' => today()->addDays(14)],
            // membre 3 -> livre 5
            ['membre_id' => 3, 'livre_id' => 5, 'emprunte_le' => today(),           'retour_prevu' => today()->addDays(14)],
            // membre 4 -> livre 3, EN RETARD de 6 jours (14 + 6 = 20 jours)
            ['membre_id' => 4, 'livre_id' => 3, 'emprunte_le' => today()->subDays(20), 'retour_prevu' => today()->subDays(6)],
        ];

        foreach ($emprunts as $emprunt) {
            Emprunt::create($emprunt);
            // Chaque emprunt consomme un exemplaire
            Livre::whereKey($emprunt['livre_id'])->decrement('disponibles');
        }
    }
}