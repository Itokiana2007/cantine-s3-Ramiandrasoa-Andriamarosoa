# Journal de travail : ETU1057

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Andriamarosoa Harena Fanamby Martchella
- **Numéro d'étudiant** : ETU4854
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/tahina-r/cantine-s3-rakotoarisoa-andrianaivo
- **Binôme** : Ramiandrasoa Itokiana Balita (ETU004643)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:27 | Clone du dépôt, `composer install`, `php bin/init-db.php`, page affichée | .. | Page d'accueil affichée |  |
| 2026-12-21 14:36 | T3 : R3 j'ai cree `src/DelaiPreparation.php` |  | | Relu par |
| 2026-12-21 14:45 | T3 : R4 j'ai cree `src/Disponibilite.php` |  | | Relu par |
| 2026-12-21 14:14 | R5 j'ai cree `src/Prix.php` |  | | Relu par |
| 2026-12-21 14:19 | R6 j'ajoute une fonction remise dans `prix.php` |  | | Relu par |
| 2026-12-21 14:29 | R6 j'ajoute une fonction arrondir dans `prix.php` |  | | Relu par |

## Difficultés rencontrées

- **Push refusé.** Tahina avait poussé avant moi : message « rejected ... fetch first ». Solution : `git pull`, puis `git push` (étape « push refusé » de `AIDE-GIT.md`).
- **Réservations annulées dans R4.** Ma requête additionnait toutes les lignes. Il fallait ajouter `statut = 'confirmee'`. Le cas N1-22 (80 + 40 = 120) l'a montré.
- **Arrondi.** J'avais fait un arrondi vers le bas : 4 950 Ar devenait 4 900 Ar au lieu de 5 000 Ar (cas N2-05).

## Apprentissages

J'ai compris l'ordre de calcul : base, majoration, remise, puis arrondi. Si on arrondit avant la remise, le montant final change. J'ai aussi compris que le travail en binôme sert surtout à tester le code de l'autre : mes erreurs, c'est Tahina qui les a trouvées.
