<?php

$wallets = [
    [
        'client' => 'Baila Wane',
        'telephone' => '771001010',
        'code' => '1234',
        'solde' => 0
    ],
    [
        'client' => 'Hawa Baila Wane',
        'telephone' => '782345678',
        'code' => '0000',
        'solde' => 100000
    ]
];

$transactions = [];

function afficherMenu()
{
    echo "\n========== MENU ==========\n";
    echo "1. Créer Wallet\n";
    echo "2. Faire Dépôt\n";
    echo "3. Faire Retrait\n";
    echo "4. Lister Wallets\n";
    echo "5. Lister Transactions\n";
    echo "0. Quitter\n";
}

function saisirWallet(): array
{
    return [
        'client' => readline("Client : "),
        'telephone' => readline("Téléphone : "),
        'code' => readline("Code secret : "),
        'solde' => (int) readline("Solde : ")
    ];
}

function saisirDepot(): array
{
    return [
        'telephone' => readline("Téléphone : "),
        'montant' => (int) readline("Montant : ")
    ];
}

function saisirRetrait(): array
{
    return [
        'telephone' => readline("Téléphone : "),
        'montant' => (int) readline("Montant : ")
    ];
}

function afficherWallet(array $wallets): void
{
    echo "\n====== LISTE DES WALLETS ======\n";

    foreach ($wallets as $wallet) {
        echo "Client : " . $wallet['client'] . "\n";
        echo "Téléphone : " . $wallet['telephone'] . "\n";
        echo "Code : " . $wallet['code'] . "\n";
        echo "Solde : " . $wallet['solde'] . "\n";
        echo "-------------------------\n";
    }
}

function afficherTransaction(array $transactions, array $wallets): void
{
    echo "\n====== TRANSACTIONS ======\n";

    foreach ($transactions as $transaction) {
        $client = $wallets[$transaction['indexClient']] ?? null;

        echo "Type : " . $transaction['type'] . "\n";
        echo "Montant : " . $transaction['montant'] . "\n";
        echo "Client : " . ($client ? $client['client'] : 'Inconnu') . "\n";
        echo "-------------------------\n";
    }
}

function validerTelephone(string $telephone): bool
{
    if (strlen($telephone) !== 9) return false;

    $prefixe = substr($telephone, 0, 2);
    $prefixes = ['77', '78', '76', '75', '70'];

    return in_array($prefixe, $prefixes, true);
}

function validerCode(string $code): bool
{
    return strlen($code) === 4;
}

function validerSolde(int $solde): bool
{
    return $solde >= 0;
}

function telephoneExiste(string $telephone): bool
{
    global $wallets;

    foreach ($wallets as $wallet) {
        if ($wallet['telephone'] === $telephone) return true;
    }

    return false;
}

function codeExiste(string $code): bool
{
    global $wallets;

    foreach ($wallets as $wallet) {
        if ($wallet['code'] === $code) return true;
    }

    return false;
}

function rechercherWallet(string $telephone): int
{
    global $wallets;

    foreach ($wallets as $index => $wallet) {
        if ($wallet['telephone'] === $telephone) return $index;
    }

    return -1;
}

function montantValide(int $montant): bool
{
    return $montant > 0;
}

function soldeSuffisant(int $indexClient, int $montant): bool
{
    global $wallets;

    return $wallets[$indexClient]['solde'] >= $montant;
}

function calculerFrais(int $montant): float
{
    $frais = $montant * 0.01;
    if ($frais > 5000) $frais = 5000;
    return $frais;
}

function ajouterWallet(array $wallet): void
{
    global $wallets;
    $wallets[] = $wallet;
}

function creerWallet(): void
{
    $wallet = saisirWallet();

    if (!validerTelephone($wallet['telephone'])) {
        echo "Téléphone invalide\n";
        return;
    }

    if (telephoneExiste($wallet['telephone'])) {
        echo "Téléphone déjà utilisé\n";
        return;
    }

    if (!validerCode($wallet['code'])) {
        echo "Code invalide\n";
        return;
    }

    if (codeExiste($wallet['code'])) {
        echo "Code déjà utilisé\n";
        return;
    }

    if (!validerSolde($wallet['solde'])) {
        echo "Solde invalide\n";
        return;
    }

    ajouterWallet($wallet);
    echo "Wallet créé avec succès\n";
}

function ajouterTransaction(string $type, int $montant, int $indexClient): void
{
    global $transactions;

    $transactions[] = [
        'type' => $type,
        'montant' => $montant,
        'indexClient' => $indexClient
    ];
}

function modifierSoldeDepot(int $indexClient, int $montant): void
{
    global $wallets;
    $wallets[$indexClient]['solde'] += $montant;
}

function modifierSoldeRetrait(int $indexClient, float $montant): void
{
    global $wallets;
    $wallets[$indexClient]['solde'] -= $montant;
}

function faireDepot(): void
{
    $depot = saisirDepot();

    if (!montantValide($depot['montant'])) {
        echo "Montant invalide\n";
        return;
    }

    $indexClient = rechercherWallet($depot['telephone']);

    if ($indexClient === -1) {
        echo "Wallet introuvable\n";
        return;
    }

    modifierSoldeDepot($indexClient, $depot['montant']);
    ajouterTransaction('DEPOT', $depot['montant'], $indexClient);

    echo "Dépôt effectué avec succès\n";
}

function faireRetrait(): void
{
    $retrait = saisirRetrait();

    if (!montantValide($retrait['montant'])) {
        echo "Montant invalide\n";
        return;
    }

    $indexClient = rechercherWallet($retrait['telephone']);

    if ($indexClient === -1) {
        echo "Wallet introuvable\n";
        return;
    }

    $frais = calculerFrais($retrait['montant']);
    $total = $retrait['montant'] + $frais;

    if (!soldeSuffisant($indexClient, (int) $total)) {
        echo "Solde insuffisant\n";
        return;
    }

    modifierSoldeRetrait($indexClient, $total);
    ajouterTransaction('RETRAIT', $retrait['montant'], $indexClient);

    echo "Retrait effectué avec succès\n";
}

do {
    afficherMenu();

    $choix = (int) readline("Votre choix : ");

    switch ($choix) {
        case 1:
            creerWallet();
            break;
        case 2:
            faireDepot();
            break;
        case 3:
            faireRetrait();
            break;
        case 4:
            afficherWallet($wallets);
            break;
        case 5:
            afficherTransaction($transactions, $wallets);
            break;
        case 0:
            echo "Au revoir !\n";
            break;
        default:
            echo "Choix invalide\n";
    }

} while ($choix !== 0);

