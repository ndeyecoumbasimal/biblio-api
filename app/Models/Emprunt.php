<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Emprunt extends Model
{
    use HasFactory;

    protected $table = 'emprunts';

    protected $fillable = [
        'livre_id',
        'membre_id',
        'emprunte_le',
        'retour_prevu',
        'rendu_le',
    ];

    protected function casts(): array
    {
        return [
            'emprunte_le'  => 'date',
            'retour_prevu' => 'date',
            'rendu_le'     => 'date',
        ];
    }

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class);
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    // Un emprunt est en retard s'il n'est pas rendu et que la date prévue est passée
    protected function enRetard(): Attribute
    {
        return Attribute::get(
            fn () => $this->rendu_le === null && $this->retour_prevu->lt(today())
        );
    }
}