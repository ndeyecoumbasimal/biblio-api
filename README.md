# API de bibliothèque : Laravel 13

API REST pour l'application mobile de la bibliothèque de l'université :
gestion des livres, des auteurs, des membres et des emprunts.

## Prérequis

- PHP 8.3 ou plus (avec l'extension `pdo_sqlite`)
- Composer
- Git

## Installation

```bash
git clone <url-du-depot>
cd biblio-api
composer install
cp .env.example .env
php artisan key:generate
```

Créer le fichier de base de données SQLite :

```bash
touch database/database.sqlite
```

(Sous Windows PowerShell : `New-Item database/database.sqlite`)

Dans `.env`, vérifier :

```
DB_CONNECTION=sqlite
```

## Lancement

Créer les tables et remplir la base avec les données de démonstration :

```bash
php artisan migrate:fresh --seed
```

Démarrer le serveur :

```bash
php artisan serve
```

L'API est disponible sur `http://127.0.0.1:8000/api/v1`.

## Routes

| Besoin | Méthode + URI | Succès | Erreurs |
|---|---|---|---|
| Lister / chercher des livres | `GET /api/v1/livres?q=&disponible=1` | 200 | 422 |
| Voir un livre | `GET /api/v1/livres/{livre}` | 200 | 404 |
| Ajouter un livre | `POST /api/v1/livres` | 201 | 422 |
| Modifier un livre | `PATCH /api/v1/livres/{livre}` | 200 | 404, 422 |
| Supprimer un livre | `DELETE /api/v1/livres/{livre}` | 204 | 404, 409 |
| Emprunter | `POST /api/v1/emprunts` | 201 | 409, 422 |
| Rendre | `POST /api/v1/emprunts/{emprunt}/retour` | 200 | 404, 409 |
| Emprunts d'un membre | `GET /api/v1/membres/{membre}/emprunts` | 200 | 404 |

Les listes sont paginées (10 par page). Toutes les réponses sont en JSON.

## Codes d'erreur métier (409)

| Code | Situation |
|---|---|
| `livre_indisponible` | Plus d'exemplaire disponible |
| `membre_en_retard` | Le membre a un emprunt en retard |
| `limite_atteinte` | Le membre a déjà 3 emprunts en cours |
| `deja_rendu` | L'emprunt a déjà été rendu |
| `livre_utilise` | Suppression d'un livre déjà emprunté |

Une ressource inconnue renvoie 404 avec le code `introuvable`.

## Tests

```bash
php artisan test
```

## Collection Postman

La collection est dans `docs/biblio-api.postman_collection.json`
(à importer dans Postman : **Import** → sélectionner le fichier).
Les 9 premières requêtes correspondent au scénario de validation du sujet
et doivent être jouées dans l'ordre, sur une base fraîchement remplie.

## Architecture

- `app/Services/EmpruntService.php` : règles de gestion des emprunts
- `app/Exceptions/RegleMetierException.php` : erreurs métier (409)
- `app/Http/Requests/` : validation des données entrantes (Form Requests)
- `app/Http/Resources/` : format JSON des réponses (API Resources)
- `app/Http/Controllers/Api/V1/` : contrôleurs (minces)