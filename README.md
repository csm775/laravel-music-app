# Sahel Sound

Application de musique faite avec Laravel, Inertia et Vue pour le cours Laravel / VueJS de l'IIM.

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Si la commande `migrate` demande de créer la base SQLite, répondre oui. Le site est ensuite sur http://localhost:8000

## Comptes de test

| Email | Mot de passe | Rôle |
| --- | --- | --- |
| admin@sahelsound.test | password | admin |
| user@sahelsound.test | password | utilisateur |

## Fonctionnalités

- Liste des morceaux avec recherche, filtre par genre et lecteur audio
- Ajout, modification et suppression des morceaux (admin)
- Playlists de l'utilisateur connecté, avec le nombre d'écoutes de chaque morceau
- Clés API dans le dashboard (création, renommage, suppression)

## API

Se connecter, aller dans « Clés API » et créer une clé. Elle est hashée en base, donc affichée une seule fois.

```bash
curl -H "x-api-key: VOTRE_CLE" http://localhost:8000/api/playlists
```

La route renvoie les playlists de l'utilisateur avec leurs morceaux. Si la clé est absente ou fausse, elle renvoie une erreur 401.

## Tests

```bash
php artisan test
```
