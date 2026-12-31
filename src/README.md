# StageLink — Task 5 (Code)

Laravel + Blade + SQLite. Fichiers à déposer dans un projet Laravel neuf, structure miroir.
Aucun package ajouté, pas de Breeze, pas de couche service.

## Installation (Fedora, une commande par ligne)

```bash
composer create-project laravel/laravel stagelink
```
```bash
cd stagelink
```
```bash
cp -r /chemin/vers/hacknate/src/app/Models/* app/Models/
```
```bash
cp -r /chemin/vers/hacknate/src/app/Http/Controllers/* app/Http/Controllers/
```
```bash
cp /chemin/vers/hacknate/src/routes/web.php routes/web.php
```
```bash
cp /chemin/vers/hacknate/src/database/migrations/* database/migrations/
```
```bash
cp /chemin/vers/hacknate/src/database/seeders/DatabaseSeeder.php database/seeders/
```
```bash
cp -r /chemin/vers/hacknate/src/resources/views/* resources/views/
```
```bash
cp /chemin/vers/hacknate/src/tests/Feature/StageLinkTest.php tests/Feature/
```
```bash
touch database/database.sqlite
```
```bash
php artisan migrate --seed
```
```bash
php artisan test --filter=StageLinkTest
```
```bash
php artisan serve
```

SQLite est le défaut Laravel : vérifier `DB_CONNECTION=sqlite` dans `.env`.

## Comptes démo (mot de passe : `password`)

- Étudiant : etudiant@stagelink.ma
- Entreprise : entreprise@stagelink.ma
- Admin : admin@stagelink.ma

## Périmètre

Auth par rôle, offres avec recherche/filtres domaine/ville, candidature unique
avec contrôle deadline, CRUD entreprise sur ses offres, changement de statut
par le propriétaire, tableau de bord étudiant trié par deadline.
Hors périmètre : messagerie, paiement, matching IA, upload CV (lien seulement).
