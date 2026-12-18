<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Prix
{
    public const MAJORATION_EXPRESS_POURCENT = 10;
    public const REMISE_GRAND_GROUPE_POURCENT = 10;
    public const SEUIL_GRAND_GROUPE = 100;

    public static function nombreJours(string $dateDebut, string $dateFin): int
    {
        $a = new DateTime($dateDebut);
        $b = new DateTime($dateFin);

        return (int) $a->diff($b)->format('%a') + 1;
    }

    public static function repas(int $couverts, int $jours): int
    {
        return $couverts * $jours;
    }

    public static function prixCouvert(PDO $pdo, string $menu): ?int
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prix = $stmt->fetchColumn();

        return $prix === false ? null : (int) $prix;
    }

    public static function base(int $repas, int $prixCouvert): int
    {
        return $repas * $prixCouvert;
    }

    public static function majoration(int $base, int $ecart): int
    {
        if ($ecart >= 2 && $ecart <= 4) {
            return intdiv($base * self::MAJORATION_EXPRESS_POURCENT, 100);
        }

        return 0;
    }

    public static function remise(int $montantApresMajoration, int $repas): int
    {
        if ($repas >= self::SEUIL_GRAND_GROUPE) {
            return intdiv($montantApresMajoration * self::REMISE_GRAND_GROUPE_POURCENT, 100);
        }

        return 0;
    }

    public static function arrondir(int $montant): int
    {
        return intdiv($montant + 99, 100) * 100;
    }


    public static function calculer(
        PDO $pdo,
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        $prixCouvert = self::prixCouvert($pdo, $menu) ?? 0;
        $repas = self::repas($couverts, self::nombreJours($dateDebut, $dateFin));
        $ecart = DelaiPreparation::ecart($dateJour, $dateDebut);

        $base = self::base($repas, $prixCouvert);

        // return $base + self::majoration($base, $ecart);

        // $apresMajoration = $base + self::majoration($base, $ecart);
        // return $apresMajoration - self::remise($apresMajoration, $repas);

        $apresMajoration = $base + self::majoration($base, $ecart);
        $apresRemise = $apresMajoration - self::remise($apresMajoration, $repas);
        return self::arrondir($apresRemise);
    }



}