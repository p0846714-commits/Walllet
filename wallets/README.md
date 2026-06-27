# Wallets (Dépôt PHP)

## Description
Petit projet PHP (console) pour gérer des wallets (création, dépôt, retrait) et afficher la liste des wallets ainsi que l’historique des transactions.

Le projet contient deux scripts :
- `index.php` : version de base (création + simulation de transactions)
- `index1.php` : version interactive (menu)

## Lancer le script
Dans un terminal, place-toi dans le dossier du projet puis exécute :

```bash
php index1.php
```

ou

```bash
php index.php
```

## Fonctionnalités (notamment `index1.php`)
- Créer un wallet
- Faire un dépôt
- Faire un retrait (avec calcul de frais)
- Lister les wallets
- Lister les transactions

## Notes
- Les données sont stockées en mémoire (tableaux PHP). Après fermeture du script, tout est perdu.

