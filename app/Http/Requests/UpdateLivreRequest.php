<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'auteur_id' => ['sometimes', 'required', 'integer', 'exists:auteurs,id'],
            'titre'     => ['sometimes', 'required', 'string', 'max:255'],
            'isbn'      => [
                'sometimes', 'required', 'string', 'max:20',
                // unique, mais on ignore le livre qu'on est en train de modifier
                Rule::unique('livres', 'isbn')->ignore($this->route('livre')),
            ],
            'annee'     => ['sometimes', 'nullable', 'integer', 'min:1000', 'max:' . now()->year],
            // Interdits ici (le changement d'exemplaires est un bonus du TD)
            'exemplaires' => ['prohibited'],
            'disponibles' => ['prohibited'],
        ];
    }
}