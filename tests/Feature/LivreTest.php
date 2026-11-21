<?php

use App\Models\Auteur;
use App\Models\Emprunt;
use App\Models\Livre;

// ---------- Règle 1 : un livre a un auteur et un nombre d'exemplaires ----------

it('crée un livre avec son auteur et ses exemplaires', function () {
    $auteur = Auteur::factory()->create();

    $this->postJson('/api/v1/livres', [
        'auteur_id'   => $auteur->id,
        'titre'       => 'Test',
        'isbn'        => '978-2-0000-0099-9',
        'exemplaires' => 2,
    ])
        ->assertStatus(201)
        ->assertJsonPath('data.exemplaires', 2)
        ->assertJsonPath('data.disponibles', 2)
        ->assertJsonPath('data.auteur.id', $auteur->id);
});

it('interdit au client d\'envoyer le champ disponibles', function () {
    $auteur = Auteur::factory()->create();

    $this->postJson('/api/v1/livres', [
        'auteur_id'   => $auteur->id,
        'titre'       => 'Test',
        'isbn'        => '978-2-0000-0099-9',
        'exemplaires' => 2,
        'disponibles' => 99,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['disponibles']);
});

it('refuse un ISBN déjà utilisé', function () {
    $livre = Livre::factory()->create();

    $this->postJson('/api/v1/livres', [
        'auteur_id'   => $livre->auteur_id,
        'titre'       => 'Autre',
        'isbn'        => $livre->isbn,
        'exemplaires' => 1,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['isbn']);
});

// ---------- Règle 6 : on ne supprime pas un livre déjà emprunté ----------

it('refuse de supprimer un livre déjà emprunté', function () {
    $livre = Livre::factory()->create();
    Emprunt::factory()->create(['livre_id' => $livre->id]);

    $this->deleteJson("/api/v1/livres/{$livre->id}")
        ->assertStatus(409)
        ->assertJson(['code' => 'livre_utilise']);

    $this->assertDatabaseHas('livres', ['id' => $livre->id]);
});

it('supprime un livre jamais emprunté', function () {
    $livre = Livre::factory()->create();

    $this->deleteJson("/api/v1/livres/{$livre->id}")->assertStatus(204);

    $this->assertDatabaseMissing('livres', ['id' => $livre->id]);
});

// ---------- Lecture ----------

it('filtre les livres disponibles', function () {
    Livre::factory()->count(2)->create();
    Livre::factory()->indisponible()->create();

    $this->getJson('/api/v1/livres?disponible=1')
        ->assertStatus(200)
        ->assertJsonCount(2, 'data');
});

it('renvoie 404 introuvable pour un livre inconnu', function () {
    $this->getJson('/api/v1/livres/999')
        ->assertStatus(404)
        ->assertJson(['code' => 'introuvable']);
});