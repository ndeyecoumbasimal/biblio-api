<?php

use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Membre;

// ---------- Règle 2 : il faut un exemplaire disponible ----------

it('refuse un emprunt quand il ne reste plus d\'exemplaire', function () {
    $livre  = Livre::factory()->indisponible()->create();
    $membre = Membre::factory()->create();

    $this->postJson('/api/v1/emprunts', [
        'livre_id'  => $livre->id,
        'membre_id' => $membre->id,
    ])
        ->assertStatus(409)
        ->assertJson(['code' => 'livre_indisponible']);
});

it('décrémente les exemplaires disponibles après un emprunt', function () {
    $livre  = Livre::factory()->create(['exemplaires' => 3, 'disponibles' => 3]);
    $membre = Membre::factory()->create();

    $this->postJson('/api/v1/emprunts', [
        'livre_id'  => $livre->id,
        'membre_id' => $membre->id,
    ])->assertStatus(201);

    expect($livre->fresh()->disponibles)->toBe(2);
});

// ---------- Règle 3 : maximum 3 emprunts en cours ----------

it('refuse un 4e emprunt en cours', function () {
    $membre = Membre::factory()->create();
    Emprunt::factory()->count(3)->create(['membre_id' => $membre->id]);
    $livre = Livre::factory()->create();

    $this->postJson('/api/v1/emprunts', [
        'livre_id'  => $livre->id,
        'membre_id' => $membre->id,
    ])
        ->assertStatus(409)
        ->assertJson(['code' => 'limite_atteinte']);
});

it('ne compte pas les emprunts déjà rendus dans la limite de 3', function () {
    $membre = Membre::factory()->create();
    Emprunt::factory()->count(3)->rendu()->create(['membre_id' => $membre->id]);
    $livre = Livre::factory()->create();

    $this->postJson('/api/v1/emprunts', [
        'livre_id'  => $livre->id,
        'membre_id' => $membre->id,
    ])->assertStatus(201);
});

// ---------- Règle 4 : un emprunt en retard bloque ----------

it('refuse un emprunt à un membre qui a un emprunt en retard', function () {
    $membre = Membre::factory()->create();
    Emprunt::factory()->enRetard()->create(['membre_id' => $membre->id]);
    $livre = Livre::factory()->create();

    $this->postJson('/api/v1/emprunts', [
        'livre_id'  => $livre->id,
        'membre_id' => $membre->id,
    ])
        ->assertStatus(409)
        ->assertJson(['code' => 'membre_en_retard']);
});

// ---------- Règle 5 : 14 jours, et un seul retour ----------

it('fixe le retour prévu à 14 jours après l\'emprunt', function () {
    $livre  = Livre::factory()->create();
    $membre = Membre::factory()->create();

    $this->postJson('/api/v1/emprunts', [
        'livre_id'  => $livre->id,
        'membre_id' => $membre->id,
    ])
        ->assertStatus(201)
        ->assertJsonPath('data.emprunte_le', today()->toDateString())
        ->assertJsonPath('data.retour_prevu', today()->addDays(14)->toDateString())
        ->assertJsonPath('data.rendu_le', null)
        ->assertJsonPath('data.en_retard', false);
});

it('permet de rendre un livre et remet l\'exemplaire disponible', function () {
    $livre   = Livre::factory()->create(['exemplaires' => 3, 'disponibles' => 2]);
    $emprunt = Emprunt::factory()->create(['livre_id' => $livre->id]);

    $this->postJson("/api/v1/emprunts/{$emprunt->id}/retour")
        ->assertStatus(200);

    expect($livre->fresh()->disponibles)->toBe(3);
    expect($emprunt->fresh()->rendu_le)->not->toBeNull();
});

it('refuse de rendre deux fois le même emprunt', function () {
    $emprunt = Emprunt::factory()->rendu()->create();

    $this->postJson("/api/v1/emprunts/{$emprunt->id}/retour")
        ->assertStatus(409)
        ->assertJson(['code' => 'deja_rendu']);
});

// ---------- Erreurs 404 et 422 ----------

it('renvoie 404 introuvable pour un emprunt inconnu', function () {
    $this->postJson('/api/v1/emprunts/999/retour')
        ->assertStatus(404)
        ->assertJson(['code' => 'introuvable']);
});

it('renvoie 422 quand les données de l\'emprunt sont absentes', function () {
    $this->postJson('/api/v1/emprunts', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['livre_id', 'membre_id']);
});