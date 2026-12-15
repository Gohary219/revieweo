<?php
/**
 * critique_form.php
 * Rôle : permettre à un critique (rôle 2) ou à un admin (rôle 3)
 * de rédiger et de publier une critique d'album, avec un ou plusieurs genres.
 * Tables utilisées : critique, categorie, critique_categorie.
 */

require 'includes/auth.php'; // session + fonctions de protection
require 'includes/db.php';   // connexion PDO ($pdo)

// Seuls les critiques (2) et les admins (3) peuvent publier (cahier des charges).
exigerRole(2);

$erreurs = [];                    // messages d'erreur à afficher
$donnees = [                      // valeurs saisies, pour réafficher le formulaire
    'titre' => '', 'album' => '', 'artiste' => '',
    'contenu' => '', 'note' => '', 'genres' => [],
];

// On récupère tous les genres pour afficher les cases à cocher.
$genres = $pdo->query('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();

// Le formulaire a-t-il été envoyé ? (méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupération des champs (trim enlève les espaces autour)
    $donnees['titre']   = trim($_POST['titre'] ?? '');
    $donnees['album']   = trim($_POST['album'] ?? '');
    $donnees['artiste'] = trim($_POST['artiste'] ?? '');
    $donnees['contenu'] = trim($_POST['contenu'] ?? '');
    $donnees['note']    = (int) ($_POST['note'] ?? 0);
    $donnees['genres']  = array_map('intval', $_POST['genres'] ?? []);

    // 2. Validation côté serveur (on ne fait jamais confiance au navigateur)
    if ($donnees['titre'] === '' || $donnees['album'] === '' || $donnees['artiste'] === '') {
        $erreurs[] = 'Le titre, l\'album et l\'artiste sont obligatoires.';
    }
    if ($donnees['contenu'] === '') {
        $erreurs[] = 'Le contenu de la critique est obligatoire.';
    }
    if ($donnees['note'] < 1 || $donnees['note'] > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }
    if (count($donnees['genres']) === 0) {
        $erreurs[] = 'Choisis au moins un genre.';
    }

    // 3. Si tout est valide, on enregistre en base
    if (empty($erreurs)) {
        try {
            // Transaction : les 2 enregistrements réussissent ensemble, ou aucun.
            $pdo->beginTransaction();

            // Requête préparée (?) : protège contre les injections SQL
            $stmt = $pdo->prepare(
                'INSERT INTO critique (titre, album, artiste, contenu, note, date_creation, id_user)
                 VALUES (?, ?, ?, ?, ?, CURDATE(), ?)'
            );
            $stmt->execute([
                $donnees['titre'], $donnees['album'], $donnees['artiste'],
                $donnees['contenu'], $donnees['note'], userId(),
            ]);

            // Id de la critique qu'on vient de créer
            $idCritique = (int) $pdo->lastInsertId();

            // Une ligne par genre choisi dans la table de liaison
            $lien = $pdo->prepare(
                'INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)'
            );
            foreach (array_unique($donnees['genres']) as $idGenre) {
                $lien->execute([$idCritique, $idGenre]);
            }

            $pdo->commit(); // tout s'est bien passé : on valide

            // Redirection après succès : évite le renvoi du formulaire si on recharge la page
            header('Location: critique_form.php?publie=1');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack(); // erreur : on annule tout
            $erreurs[] = 'Erreur lors de l\'enregistrement, réessaie.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Publier une critique - REVIEWEO</title>
</head>
<body>
    <h1>Publier une critique</h1>

    <?php if (isset($_GET['publie'])): ?>
        <p style="color:green;">Ta critique a bien été publiée !</p>
    <?php endif; ?>

    <?php foreach ($erreurs as $erreur): ?>
        <!-- htmlspecialchars : empêche l'injection de HTML/JS (faille XSS) -->
        <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>
            <label>Titre de la critique<br>
            <input type="text" name="titre" required
                   value="<?= htmlspecialchars($donnees['titre']) ?>"></label>
        </p>
        <p>
            <label>Album<br>
            <input type="text" name="album" required
                   value="<?= htmlspecialchars($donnees['album']) ?>"></label>
        </p>
        <p>
            <label>Artiste<br>
            <input type="text" name="artiste" required
                   value="<?= htmlspecialchars($donnees['artiste']) ?>"></label>
        </p>
        <p>
            <label>Note (1 à 5)<br>
            <input type="number" name="note" min="1" max="5" required
                   value="<?= htmlspecialchars((string) $donnees['note']) ?>"></label>
        </p>
        <p>
            <label>Ta critique<br>
            <textarea name="contenu" rows="8" cols="60" required><?= htmlspecialchars($donnees['contenu']) ?></textarea></label>
        </p>

        <fieldset>
            <legend>Genres</legend>
            <?php foreach ($genres as $genre): ?>
                <label>
                    <input type="checkbox" name="genres[]" value="<?= $genre['id'] ?>"
                        <?= in_array((int) $genre['id'], $donnees['genres'], true) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($genre['nom']) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <p><button type="submit">Publier</button></p>
    </form>
</body>
</html>