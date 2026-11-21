<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'auteur_id'   => ['required', 'integer', 'exists:auteurs,id'],
            'titre'       => ['required', 'string', 'max:255'],
            'isbn'        => ['required', 'string', 'max:20', 'unique:livres,isbn'],
            'annee'       => ['nullable', 'integer', 'min:1000', 'max:' . now()->year],
            'exemplaires' => ['required', 'integer', 'min:1'],
            // Le client n'a pas le droit d'envoyer "disponibles"
            'disponibles' => ['prohibited'],
        ];
    }
}