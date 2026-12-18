# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Ramiandrasoa Balita Itokiana | ETU4643 | Itokiana2007 |
| Étudiant B | Andriamarosoa Harena Fanamby Martchella| ETU4854 | Martch4854 |

Adresse du dépôt public : https://github.com/Itokiana2007/cantine-s3-Ramiandrasoa-Andriamarosoa.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

On a décidé de travailler sur des branches différentes à chaque niveau et de merge quand on est vraiment sûr que chaque fonctionnalité marche correctement. On a pas fait tout les tests pour "optimiser" notre temps. L'utilisation d'intelligence artificielle était fortement présente dans le projet (mis à part les journaux évidemment).Vu le temps qui nous restait on a essayé de finir le bonus sans l'aide d'IA.   
---

## Réponses aux questions de réflexion

### Niveau 1

1. Le navigateur peut être contourné : on peut modifier la page.
2. Elle est appliquée dans Disponibilite::couvertsReserves(), dans la requête SQL, avec la condition statut = 'confirmee'. Si on l'oubliait, les réservations annulées occuperaient encore des places.
3. Une saisie peut violer plusieurs règles à la fois.

### Niveau 2

1. Entiers et non flottants : en PHP, 0.1 + 0.2 == 0.3 donne faux, car les flottants sont stockés en binaire et 0.1 n'a pas de représentation exacte.
2. Annuler plutôt que supprimer : on garde l'historique. Avec une suppression, on perdrait la date d'annulation . 
3. le résultat ne dépend plus du jour où on les lance.
