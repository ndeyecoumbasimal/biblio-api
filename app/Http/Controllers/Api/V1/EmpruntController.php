<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmpruntRequest;
use App\Http\Resources\EmpruntResource;
use App\Models\Emprunt;
use App\Services\EmpruntService;

class EmpruntController extends Controller
{
    /**
     * POST /api/v1/emprunts
     */
    public function store(StoreEmpruntRequest $request, EmpruntService $service)
    {
        $emprunt = $service->emprunter(
            $request->validated('livre_id'),
            $request->validated('membre_id')
        );

        return (new EmpruntResource($emprunt->load('livre')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * POST /api/v1/emprunts/{emprunt}/retour
     */
    public function retour(Emprunt $emprunt, EmpruntService $service)
    {
        $emprunt = $service->rendre($emprunt);

        return new EmpruntResource($emprunt->load('livre'));
    }
}