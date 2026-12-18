<?php
declare(strict_types=1);

namespace App;

use DateInterval;
use DateTime;
use PDO;

final class Disponibilite
{
    public const CAPACITE_PAR_JOUR = 120;

    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin   >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }
    public static function verifier(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $texte = $jour->format('Y-m-d');
            $reserves = self::couvertsReserves($pdo, $texte);

            if ($reserves + $couverts > self::CAPACITE_PAR_JOUR) {
                return sprintf(
                    'R4 : le %s, %d couverts sont déjà réservés ; en ajouter %d dépasserait la capacité de %d couverts par jour.',
                    $texte,
                    $reserves,
                    $couverts,
                    self::CAPACITE_PAR_JOUR
                );
            }

            $jour->add(new DateInterval('P1D'));
        }

        return null;
    }
}