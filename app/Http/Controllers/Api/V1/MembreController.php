<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmpruntResource;
use App\Models\Membre;

class MembreController extends Controller
{
    /**
     * GET /api/v1/membres/{membre}/emprunts
     */
    public function emprunts(Membre $membre)
    {
        $emprunts = $membre->emprunts()
            ->with('livre')
            ->orderByDesc('id')
            ->paginate(10);

        return EmpruntResource::collection($emprunts);
    }
}