<?php

use App\Http\Controllers\Api\V1\EmpruntController;
use App\Http\Controllers\Api\V1\LivreController;
use App\Http\Controllers\Api\V1\MembreController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('livres', LivreController::class)
        ->parameters(['livres' => 'livre']);

    Route::post('emprunts', [EmpruntController::class, 'store']);
    Route::post('emprunts/{emprunt}/retour', [EmpruntController::class, 'retour']);

    Route::get('membres/{membre}/emprunts', [MembreController::class, 'emprunts']);
});