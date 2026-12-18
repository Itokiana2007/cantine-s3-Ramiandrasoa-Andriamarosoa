# Journal de travail : ETU4643


- **Nom et prénom** : Ramiandrasoa Balita Itokiana
- **Numéro d'étudiant** : ETU4643
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Itokiana2007/cantine-s3-Ramiandrasoa-Andriamarosoa.git
- **Binôme** : Andriamarosoa Fanamby Harena Martchella (ETU4854)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 13:50 | Dépôt public créé, premier commit « Projet de départ » | 3e7a1b0 | Page d'accueil affichée | Miora a cloné le dépôt et lancé la page : elle voit la même liste de 10 réservations |
| 2026-12-18 14:40 | Niveau 1 , mise en place des règles R1 et R2 pour le formulaire | 4f09563 | N1-01-08 |  |
| 2026-12-18 15:15 | T6 , annulation avec règle R8 |  | N2-10-14 |  |


## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
