<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Validation
{
    public const COUVERTS_MAX = 50;
    public const DUREE_MAX = 5;

    /** R1 : nom (1 à 40 caractères), couverts (entier 1 à 50), menu existant. */
    public static function verifierR1(string $client, string $couverts, string $menu, PDO $pdo): ?string
    {
        $longueur = mb_strlen($client);
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        // Seulement des chiffres : refuse "abc", "12,5", "-3", "1e2"
        if (!preg_match('/^[0-9]{1,9}$/', $couverts)
            || (int) $couverts < 1
            || (int) $couverts > self::COUVERTS_MAX) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à ' . self::COUVERTS_MAX . '.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /** R2 : dates valides (AAAA-MM-JJ), fin >= début, durée <= 5 jours. */
    public static function verifierR2(string $debut, string $fin): ?string
    {
        $d = self::lireDate($debut);
        $f = self::lireDate($fin);
        if ($d === null || $f === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($f < $d) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        if (self::nombreJours($debut, $fin) > self::DUREE_MAX) {
            return 'R2 : la durée est d\'au plus ' . self::DUREE_MAX . ' jours (premier et dernier jour compris).';
        }

        return null;
    }

    /** Renvoie un DateTime, ou null si le texte n'est pas une vraie date AAAA-MM-JJ. */
    public static function lireDate(string $texte): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }

    /** Écart en jours de $a à $b (négatif si $b est avant $a). Dates déjà validées. */
    public static function ecartJours(string $a, string $b): int
    {
        return (int) (new DateTime($a))->diff(new DateTime($b))->format('%r%a');
    }

    /** Nombre de jours d'une période, premier et dernier jour compris. */
    public static function nombreJours(string $debut, string $fin): int
    {
        return self::ecartJours($debut, $fin) + 1;
    }
}