# Buvette Badminton Trèbes-Carcassonne

Application de gestion de buvette associative : produits, recettes, stock, ventes, événements, rapports et images produits locales.

## Structure

- public/ : racine web et points d’entrée.
- app/ : noyau MVC, contrôleurs, vues et services communs.
- app/Views/pages/ : vues métier accessibles via les contrôleurs publics.
- public/assets/ : images produits et feuilles de style exposées par le serveur.
- data/ : base SQLite et sessions locales.

## Démarrage local

Depuis le dossier public :

cd /d C:\Users\Admin\Desktop\badappli\public
C:\wamp64\bin\php\php8.5.0\php.exe -S 127.0.0.1:8000

Puis ouvrir http://127.0.0.1:8000/.

## Installation

Ouvrir /setup.php pour créer le compte administrateur.

## Tests

Les tests utilisent une base SQLite temporaire et ne modifient pas les données de production :

```powershell
C:\wamp64\bin\php\php8.5.0\php.exe tests/run.php
```

## Règle de déploiement

Le document root du serveur doit être public/. Les dossiers data/ et les fichiers de configuration ne doivent pas être exposés directement par le serveur web.
