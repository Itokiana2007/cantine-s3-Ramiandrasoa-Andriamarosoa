<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * T6 : règle R8 (annulation avec remboursement).
 */
final class Annulation
{
    /**
     * Pourcentage remboursé selon l'écart (jours entre la date du jour et le premier jour).
     * Renvoie null si l'annulation est refusée (réservation déjà commencée).
     */
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    /**
     * Tente d'annuler la réservation. Renvoie [succès, message].
     * Un refus n'enregistre rien.
     *
     * @return array{0: bool, 1: string}
     */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (Validation::lireDate($dateJour) === null) {
            return [false, 'R8 : la date du jour doit être au format AAAA-MM-JJ et exister vraiment.'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = preg_match('/^[0-9]{1,9}$/', $id) ? $stmt->fetch() : false;

        if ($reservation === false) {
            return [false, "R8 : la réservation n° $id n'existe pas."];
        }
        if ($reservation['statut'] === 'annulee') {
            return [false, "R8 : la réservation n° $id est déjà annulée."];
        }

        $ecart = Validation::ecartJours($dateJour, $reservation['date_debut']);
        $pourcentage = self::pourcentage($ecart);
        if ($pourcentage === null) {
            return [false, "R8 : la réservation n° $id a déjà commencé, elle ne peut plus être annulée."];
        }

        // Division entière : pas de nombre à virgule pour l'argent
        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :dateJour, remboursement = :remb
             WHERE id = :id"
        );
        $stmt->execute([':dateJour' => $dateJour, ':remb' => $remboursement, ':id' => $id]);

        return [true, "Réservation n° $id annulée : remboursement de "
            . number_format($remboursement, 0, '', ' ') . " Ar ($pourcentage %)."];
    }
}