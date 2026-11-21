<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membre extends Model
{
    use HasFactory;

    protected $table = 'membres';

    protected $fillable = ['nom', 'email', 'matricule'];

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class);
    }
}