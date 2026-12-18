<?php

declare(strict_types=1);
namespace App;

use PDO;
final class ChevauchementClient
{
    public static function verifier(PDO $pdo, string $client, string $dateDebut, string $dateFin): ?string
    {
        $stmt = $pdo->prepare(
            "SELECT id, client, date_debut, date_fin
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <=:fin
               AND date_fin >=:debut"
        );
        $stmt->execute([':debut' => $dateDebut, ':fin' => $dateFin]);
        $cherche = mb_strtolower(trim($client), 'UTF-8');

        foreach ($stmt->fetchAll() as $existante) {
            if (mb_strtolower(trim((string) $existante['client']), 'UTF-8') === $cherche) {
                return sprintf(
                    'B1 : %s a deja la reservation n° %d du %s au %s, qui chevauche cette periode.',
                    $client,
                    (int) $existante['id'],
                    $existante['date_debut'],
                    $existante['date_fin']
                );
            }
        }
        return null;
    }
}