# Journal IA : ETU4643

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : Ramiandrasoa Balita Itokiana 
- **Numéro d'étudiant** : ETU4643

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:44| Claude | fonction public static function verifierR2(string $debut, string $fin):  | gardée | N-01-08 | |
| 2 |2026-12-18 15:15 | Claude |demande du contenu de Annulation.php après avoir expliqué précisément la tâche attendu | gardée | N2-10-14 annulation de quelques commande | 94b9421 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :

- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
```php
// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});
```
je maitrise tout l'index.php pour être plus précis 