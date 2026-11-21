<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexLivreRequest;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;

class LivreController extends Controller
{
    /**
     * GET /api/v1/livres?q=&disponible=1
     */
    public function index(IndexLivreRequest $request)
    {
        $livres = Livre::query()
            ->with('auteur') // évite une requête SQL par livre
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');

                // Le where(function...) crée des parenthèses : (titre OU isbn OU auteur)
                // Sans elles, le "OU" casserait le filtre "disponible"
                $query->where(function ($sub) use ($q) {
                    $sub->where('titre', 'like', "%{$q}%")
                        ->orWhere('isbn', 'like', "%{$q}%")
                        ->orWhereHas('auteur', fn ($a) => $a->where('nom', 'like', "%{$q}%"));
                });
            })
            ->when($request->boolean('disponible'), function ($query) {
                $query->where('disponibles', '>', 0);
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString(); // garde ?q=... dans les liens de pagination

        return LivreResource::collection($livres);
    }

    /**
     * GET /api/v1/livres/{livre}
     */
    public function show(Livre $livre)
    {
        return new LivreResource($livre->load('auteur'));
    }

    /**
     * POST /api/v1/livres
     */
    public function store(StoreLivreRequest $request)
    {
        $data = $request->validated();

        // forceCreate car "disponibles" n'est pas dans $fillable.
        // Au départ, tous les exemplaires sont disponibles.
        $livre = Livre::forceCreate($data + ['disponibles' => $data['exemplaires']]);

        return (new LivreResource($livre->load('auteur')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PATCH /api/v1/livres/{livre}
     */
    public function update(UpdateLivreRequest $request, Livre $livre)
    {
        $livre->update($request->validated());

        return new LivreResource($livre->load('auteur'));
    }

    /**
     * DELETE /api/v1/livres/{livre}
     */
    public function destroy(Livre $livre)
    {
        // Règle 6 : on ne supprime pas un livre déjà emprunté
        if ($livre->emprunts()->exists()) {
            return response()->json([
                'message' => 'Ce livre a déjà été emprunté, il ne peut pas être supprimé.',
                'code'    => 'livre_utilise',
            ], 409);
        }

        $livre->delete();

        return response()->noContent(); // 204
    }
}