# Journal IA : ETU1057

> **Exemple fictif.**

- **Nom et prénom** : Andriamarosoa Harena Fanamby Martchella
- **Numéro d'étudiant** : ETU4854

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:20 | Claude | Écris une fonction PHP statique qui vérifie si une date de début respecte un délai minimum de 2 jours après la date du jour, en utilisant la fonction ecart(), et retourne null si la règle est respectée ou un message d'erreur sinon | La fonction que j'ai mis dans le code (gardee car j'ai fait le prompt assez precis et je trouve que ca a fait ce que je voulais) | 5fa09c3 |
| 2 | 2026-12-18 14:40 | Claude | Écris moi une fonction PHP statique qui vérifie si l'écart entre deux dates respecte un délai minimum de 2 jours et retourne un message d'erreur si ce n'est pas le cas, sinon null. | fonction verfier dans `Disponibilite.php` (gardee car j'ai verifie ce que fait self::ecart sur google , c'est ce que je demande) | | 71d3e8a |
| 3 | 2026-12-18 15:22 | ChatGPT | Écris le calcul de 10 % et l'arrondi à la centaine supérieure en PHP, avec des entiers | **Modifiée.** La réponse utilisait `intdiv($montant, 100) * 100`, qui arrondit vers le **bas** (4 950 devient 4 900). J'ai changé en `intdiv($montant + 99, 100) * 100`. La partie sur le pourcentage avec `intdiv` est restée. | N2-05 : montant attendu 5 000 Ar. Avant : 4 900 Ar. Après : 5 000 Ar. N2-08 et N2-09 aussi corrects. | a47c3e9 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'arrondi (n° 3). L'IA a donné un arrondi vers le bas. Le cas N2-05, avec sa valeur de 5 000 Ar, l'a montré tout de suite.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la boucle de R4. Pour chaque jour de la période, j'additionne les couverts des réservations confirmées qui contiennent ce jour, puis je compare à 120.
