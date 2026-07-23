# Publier le projet sur GitHub

Le dépôt GitHub doit être créé vide, sans README, sans `.gitignore` et sans licence automatique, car ces fichiers existent déjà dans le projet.

## Commandes PowerShell

Ouvrez le terminal dans le dossier du projet :

```powershell
git init
git branch -M main
git add .
git status
git commit -m "Initial commit: Glow PHP e-commerce website"
```

Reliez ensuite le dossier au dépôt GitHub vide :

```powershell
git remote add origin https://github.com/VOTRE-UTILISATEUR/NOM-DU-DEPOT.git
git push -u origin main
```

Lorsque `origin` existe déjà :

```powershell
git remote set-url origin https://github.com/VOTRE-UTILISATEUR/NOM-DU-DEPOT.git
git push -u origin main
```

## Vérifications avant le push

```powershell
Test-Path .\config.php
git status
```

`config.php` ne doit pas apparaître dans les fichiers à publier. Le dépôt ne doit contenir ni export SQL privé, ni vrais comptes, ni mots de passe personnels.
