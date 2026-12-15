<?php
/**
 * critique_modifier.php
 * Rôle : permettre à un critique de modifier SES PROPRES critiques.
 * Utilisation : critique_modifier.php?id=12
 * Tables utilisées : critique, categorie, critique_categorie.
 */

require 'includes/auth.php';
require 'includes/db.php';

exigerRole(2); // réservé aux critiques (2) et aux admins (3)

// L'id de la critique arrive dans l'URL (?id=12). (int) force un nombre entier.
$id = (int) ($_GET['id'] ?? 0);

// On charge la critique ET on vérifie qu'elle appartient à l'utilisateur connecté.
// Le "AND id_user = ?" est la règle de gestion : on ne modifie que ses propres critiques.
$stmt = $pdo->prepare('SELECT * FROM critique WHERE id = ? AND id_user = ?');
$stmt->execute([$id, userId()]);
$critique = $stmt->fetch();

// Critique inexistante ou qui appartient à quelqu'un d'autre : accès refusé
if (!$critique) {
    http_response_code(403);
    die('Accès refusé : cette critique n\'existe pas ou ne t\'appartient pas.');
}

$erreurs = [];

// Liste de tous les genres (pour les cases à cocher)
$genres = $pdo->query('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();

// Genres actuellement liés à la critique (pour pré-cocher les cases)
$stmt = $pdo->prepare('SELECT id_categorie FROM critique_categorie WHERE id_critique = ?');
$stmt->execute([$id]);
$genresChoisis = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

// Valeurs affichées dans le formulaire : celles de la base au départ
$donnees = [
    'titre'   => $critique['titre'],
    'album'   => $critique['album'],
    'artiste' => $critique['artiste'],
    'contenu' => $critique['contenu'],
    'note'    => $critique['note'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupération des champs envoyés
    $donnees['titre']   = trim($_POST['titre'] ?? '');
    $donnees['album']   = trim($_POST['album'] ?? '');
    $donnees['artiste'] = trim($_POST['artiste'] ?? '');
    $donnees['contenu'] = trim($_POST['contenu'] ?? '');
    $donnees['note']    = (int) ($_POST['note'] ?? 0);
    $genresChoisis      = array_map('intval', $_POST['genres'] ?? []);

    // 2. Validation côté serveur
    if ($donnees['titre'] === '' || $donnees['album'] === '' || $donnees['artiste'] === '') {
        $erreurs[] = 'Le titre, l\'album et l\'artiste sont obligatoires.';
    }
    if ($donnees['contenu'] === '') {
        $erreurs[] = 'Le contenu de la critique est obligatoire.';
    }
    if ($donnees['note'] < 1 || $donnees['note'] > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }
    if (count($genresChoisis) === 0) {
        $erreurs[] = 'Choisis au moins un genre.';
    }

    // 3. Mise à jour en base
    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction(); // tout réussit ensemble, ou rien

            // On remet "AND id_user = ?" dans l'UPDATE : double sécurité
            $stmt = $pdo->prepare(
                'UPDATE critique
                 SET titre = ?, album = ?, artiste = ?, contenu = ?, note = ?
                 WHERE id = ? AND id_user = ?'
            );
            $stmt->execute([
                $donnees['titre'], $donnees['album'], $donnees['artiste'],
                $donnees['contenu'], $donnees['note'], $id, userId(),
            ]);

            // Pour les genres : on supprime les anciens liens puis on remet les nouveaux
            $pdo->prepare('DELETE FROM critique_categorie WHERE id_critique = ?')->execute([$id]);
            $lien = $pdo->prepare(
                'INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)'
            );
            foreach (array_unique($genresChoisis) as $idGenre) {
                $lien->execute([$id, $idGenre]);
            }

            $pdo->commit();
            header('Location: critique_modifier.php?id=' . $id . '&modifie=1');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = 'Erreur lors de la modification, réessaie.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier ma critique - REVIEWEO</title>
</head>
<body>
    <h1>Modifier ma critique</h1>

    <?php if (isset($_GET['modifie'])): ?>
        <p style="color:green;">Ta critique a bien été modifiée.</p>
    <?php endif; ?>

    <?php foreach ($erreurs as $erreur): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p><label>Titre<br>
            <input type="text" name="titre" required value="<?= htmlspecialchars($donnees['titre']) ?>"></label></p>
        <p><label>Album<br>
            <input type="text" name="album" required value="<?= htmlspecialchars($donnees['album']) ?>"></label></p>
        <p><label>Artiste<br>
            <input type="text" name="artiste" required value="<?= htmlspecialchars($donnees['artiste']) ?>"></label></p>
        <p><label>Note (1 à 5)<br>
            <input type="number" name="note" min="1" max="5" required value="<?= htmlspecialchars((string) $donnees['note']) ?>"></label></p>
        <p><label>Ta critique<br>
            <textarea name="contenu" rows="8" cols="60" required><?= htmlspecialchars($donnees['contenu']) ?></textarea></label></p>

        <fieldset>
            <legend>Genres</legend>
            <?php foreach ($genres as $genre): ?>
                <label>
                    <input type="checkbox" name="genres[]" value="<?= $genre['id'] ?>"
                        <?= in_array((int) $genre['id'], $genresChoisis, true) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($genre['nom']) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <p><button type="submit">Enregistrer les modifications</button></p>
    </form>
      <!-- Formulaire séparé pour supprimer : envoie l'id en POST à critique_supprimer.php -->
    <form method="post" action="critique_supprimer.php"
          onsubmit="return confirm('Supprimer définitivement cette critique ?');">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <button type="submit" style="color:red;">Supprimer cette critique</button>
    </form>
</body>
</html>