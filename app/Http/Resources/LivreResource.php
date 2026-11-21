<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'titre'       => $this->titre,
            'isbn'        => $this->isbn,
            'annee'       => $this->annee,
            'exemplaires' => $this->exemplaires,
            'disponibles' => $this->disponibles,
            // L'auteur n'est inclus que s'il a été chargé avec with() / load()
            'auteur'      => new AuteurResource($this->whenLoaded('auteur')),
        ];
    }
}