<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livre extends Model
{
    use HasFactory;

    protected $table = 'livres';

    // "disponibles" est volontairement absent : le client ne peut pas l'envoyer
    protected $fillable = ['auteur_id', 'titre', 'isbn', 'annee', 'exemplaires'];

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Auteur::class);
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class);
    }
}