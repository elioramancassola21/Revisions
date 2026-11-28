# Ressources pour le BTS

Outil de révisions : matières, thèmes, chapitres, fiches, annales et suivi de progression.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Crée une base de données vide, renseigne-la dans `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), puis :

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```