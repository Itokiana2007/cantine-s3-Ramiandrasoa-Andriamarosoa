<?php

declare(strict_types=1);
namespace App;
use DateTime;

final class DelaiPreparation
{
    public const DELAI_MINIMUM = 2;

    public static function ecart(string $dateJour, string $dateDebut): int
    {
        $a = new DateTime($dateJour);
        $b = new DateTime($dateDebut);

        return (int) $a->diff($b)->format('%r%a');
    }

   
    public static function verifier(string $dateJour, string $dateDebut): ?string
    {
        $ecart = self::ecart($dateJour, $dateDebut);

        if ($ecart < self::DELAI_MINIMUM) {
            return sprintf(
                'R3 : le premier jour (%s) doit tomber au moins %d jours après la date du jour (%s).',
                $dateDebut,
                self::DELAI_MINIMUM,
                $dateJour
            );
        }

        return null;
    }
}