# Glow — Boutique e-commerce PHP/MySQL

Application e-commerce académique consacrée aux produits cosmétiques. Elle a été développée en **PHP natif**, **MySQL/MariaDB**, **Bootstrap**, JavaScript et CSS.

Cette version est destinée à une publication publique sur GitHub. Les comptes, commandes et informations personnelles de la version de travail ont été supprimés et remplacés par des données fictives.

## Fonctionnalités

- catalogue de produits cosmétiques ;
- recherche et filtrage par catégorie, sous-catégorie, marque et prix ;
- panier conservé dans la session PHP ;
- inscription et connexion ;
- mots de passe hachés avec `password_hash()` ;
- création de commandes dans une transaction MySQL ;
- historique des commandes par client ;
- espace administrateur pour gérer les produits et les clients ;
- protection CSRF des actions sensibles ;
- requêtes SQL préparées ;
- paiement simulé, sans collecte de données bancaires.

## Technologies

- PHP 8.1 ou version plus récente ;
- MySQL 8 ou MariaDB 10.4+ ;
- HTML5, CSS3 et JavaScript ;
- Bootstrap 5 ;
- serveur local XAMPP, WAMP, MAMP ou équivalent.

## Installation avec XAMPP sous Windows

### 1. Copier le projet

Placez le dossier dans :

```text
C:\xampp\htdocs\glow-ecommerce-php
```

### 2. Démarrer les services

Dans XAMPP Control Panel, démarrez :

```text
Apache
MySQL
```

### 3. Importer la base

1. Ouvrez `http://localhost/phpmyadmin`.
2. Cliquez sur **Importer**.
3. Sélectionnez :

```text
database/projects_demo.sql
```

Le script crée automatiquement la base `projects`, les tables et des données fictives.

### 4. Ouvrir l’application

```text
http://localhost/glow-ecommerce-php/
```

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@example.com` | `Admin123!` |
| Client | `client@example.com` | `Client123!` |

Ces identifiants sont exclusivement destinés à une démonstration locale.

## Configuration facultative

Par défaut, l’application utilise :

```text
Hôte : 127.0.0.1
Port : 3306
Base : projects
Utilisateur : root
Mot de passe : vide
```

Pour modifier ces paramètres :

1. copiez `config.example.php` vers `config.php` ;
2. adaptez les valeurs ;
3. ne publiez jamais `config.php` — il est exclu par `.gitignore`.

Des variables d’environnement peuvent aussi être utilisées :

```text
DB_HOST
DB_PORT
DB_NAME
DB_USER
DB_PASSWORD
```

## Structure principale

```text
.
├── database/projects_demo.sql
├── images/
├── css/
├── js/
├── bootstrap.php
├── connexionbd.php
├── index.php
├── filtrage.php
├── ajouter_panier.php
├── effectuer_commande.php
├── historique_commandes.php
├── interface_admin.php
├── connexion.php
└── inscription.php
```

## Sécurité intégrée à cette version publique

- aucune donnée personnelle réelle dans le SQL ;
- aucun mot de passe en clair ;
- inscription publique limitée au rôle `client` ;
- contrôle du rôle administrateur côté serveur ;
- protection CSRF ;
- renouvellement de l’identifiant de session après connexion ;
- prix des produits relus depuis MySQL au lieu de faire confiance au navigateur ;
- requêtes préparées pour les entrées utilisateurs ;
- transactions lors de la création d’une commande ;
- configuration locale exclue de Git.

## Limites

- le paiement est une simulation pédagogique ;
- l’application n’est pas déployée comme une boutique commerciale réelle ;
- les images, noms de marques et marques citées restent la propriété de leurs détenteurs respectifs et sont utilisés uniquement dans un contexte éducatif ;
- les actifs visuels tiers ne sont pas couverts par la licence du code.

## Publication GitHub

Consultez [`GITHUB_UPLOAD.md`](GITHUB_UPLOAD.md) pour les commandes exactes.

## Licence

Le code source original et les modifications publiques sont distribués sous licence MIT. Les logos, marques et ressources visuelles tierces ne sont pas inclus dans cette licence.
