<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;
use App\Annulation;
use App\DelaiPreparation; 
use App\Disponibilite; 
use App\Prix; 
use App\ChevauchementClient;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// T1 : réservation (niveau 1 : R1 à R4, montant à 0 pour l'instant).
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();

    // Lecture des champs : toujours du texte (un champ absent ou tableau devient '')
    $lire = static fn(string $cle): string => is_string($d[$cle] ?? null) ? $d[$cle] : '';
    $client = trim($lire('client'));
    $menu = $lire('menu');
    $couverts = trim($lire('couverts'));
    $debut = trim($lire('date_debut'));
    $fin = trim($lire('date_fin'));
    $dateJour = trim($lire('date_jour'));

    // Contrôles dans l'ordre : le premier refus s'affiche seul
    $erreur = Validation::verifierR1($client, $couverts, $menu, $pdo);
    $erreur ??= Validation::lireDate($dateJour) === null
        ? 'R2 : la date du jour doit être au format AAAA-MM-JJ et exister vraiment.'
        : null;
    $erreur ??= Validation::verifierR2($debut, $fin);


    // T3 (B) : à décommenter quand src/Disponibilite.php sera poussé
    if ($erreur === null) {
        $erreur = DelaiPreparation::verifier($dateJour, $debut);
    }

    if ($erreur === null) {
        $erreur = Disponibilite::verifier($pdo, $debut, $fin, (int) $couverts);
    }

        if ($erreur === null) {
        $erreur = ChevauchementClient::verifier($pdo, $client, $debut, $fin);
    }


    if ($erreur === null) {
        $montant = Prix::calculer($pdo, $menu, (int) $couverts, $debut, $fin, $dateJour);

        $stmt = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :dateJour)"
        );
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => (int) $couverts,
            ':debut' => $debut,
            ':fin' => $fin,
            ':montant' => $montant,
            ':dateJour' => $dateJour,
        ]);
        $message = 'Réservation n° ' . $pdo->lastInsertId() . ' confirmée pour ' . $client
            . ' (montant : ' . number_format($montant, 0, '', ' ') . ' Ar).';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $erreur ?? $message,
        'type' => $erreur === null ? 'succes' : 'erreur',
        'saisie' => $erreur === null ? [] : $d,
        'dateJour' => Validation::lireDate($dateJour) !== null ? $dateJour : '2026-03-02',
    ]);
});



// T6 : annulation avec remboursement (R8).
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $dateJour = trim((string) (Flight::request()->data['date_jour'] ?? ''));

    [$ok, $message] = Annulation::annuler($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $ok ? 'succes' : 'erreur',
        'saisie' => [],
        'dateJour' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateJour) ? $dateJour : '2026-03-02',
    ]);
});

Flight::start();
