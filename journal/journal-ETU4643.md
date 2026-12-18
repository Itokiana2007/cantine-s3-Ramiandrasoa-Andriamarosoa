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
| 2026-12-18 15:15 | T6 , annulation avec règle R8 | 94b9421 | N2-10-14 |  |

## Difficultés rencontrées
- Installation de composer , la commande dans le .md ne marchait pas sur mon OS. 



## Apprentissages

- Meilleur compréhension des branches sur github pour ne pas écraser le travail de l'autre si jamais. 
- J'ai appris également l'existence de composer (qui n'a pas fonctionné pour mon projet); j'ai lancé avec /opt/lampp/bin/php -S localhost:8001 -t public , puis j'ai du utiliser chatgpt pour m'aider à installer correctement composer sur Arch avec 
```bash
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer 
```
- J'ai appris l'existence de ce genre de syntaxe suite à une réponse de Claude : @return array{0: bool, 1: string}
- J'ai appris qu'on pouvait faire : 
pour compléter la requête comme avec les "?" en java 
```php 
$stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :dateJour, remboursement = :remb
             WHERE id = :id"
        );
        $stmt->execute([':dateJour' => $dateJour, ':remb' => $remboursement, ':id' => $id]);

```
- J'ai appris que strict_types=1 rendait php plus stricte 