<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pas d'authentification dans ce TD
    }

    public function rules(): array
    {
        return [
            'q'          => ['nullable', 'string', 'max:100'],
            'disponible' => ['nullable', 'boolean'],
            'page'       => ['nullable', 'integer', 'min:1'],
        ];
    }
}