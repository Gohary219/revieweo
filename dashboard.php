<?php
/**
 * dashboard.php
 * Rôle : tableau de bord du critique (rôle 2) ou de l'admin (rôle 3).
 * Il affiche :
 *   - des statistiques (nombre de critiques, note moyenne, likes reçus)
 *   - la liste de SES critiques avec les actions Modifier / Supprimer
 * Tables utilisées : critique, critique_categorie, categorie, like.
 */

require 'includes/auth.php';
require 'includes/db.php';

exigerRole(2); // réservé aux critiques (2) et aux admins (3)

// Une seule requête récupère toutes les critiques de l'utilisateur connecté.
// Les deux sous-requêtes calculent pour chaque critique :
//   - nb_likes : le nombre de lignes dans la table `like`
//   - genres   : les noms des genres, regroupés dans un texte ("Rap, Jazz")
// `like` est un mot réservé en SQL : on l'écrit entre accents graves.
$stmt = $pdo->prepare(
    'SELECT c.id, c.titre, c.album, c.artiste, c.note, c.date_creation, c.epingle,
            (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = c.id) AS nb_likes,
            (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR \', \')
               FROM critique_categorie cc
               JOIN categorie cat ON cat.id = cc.id_categorie
              WHERE cc.id_critique = c.id) AS genres
       FROM critique c
      WHERE c.id_user = ?
      ORDER BY c.date_creation DESC, c.id DESC'
);
$stmt->execute([userId()]); // userId() vient de includes/auth.php
$critiques = $stmt->fetchAll();

// Statistiques calculées en PHP à partir de la liste récupérée
$nbCritiques = count($critiques);
$totalLikes  = array_sum(array_column($critiques, 'nb_likes'));
$noteMoyenne = $nbCritiques > 0
    ? round(array_sum(array_column($critiques, 'note')) / $nbCritiques, 1)
    : null; // pas de moyenne s'il n'y a aucune critique
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon tableau de bord - REVIEWEO</title>
</head>
<body>
    <h1>Mon tableau de bord</h1>

    <?php if (isset($_GET['supprime'])): ?>
        <p style="color:green;">La critique a bien été supprimée.</p>
    <?php endif; ?>

    <!-- Statistiques -->
    <ul>
        <li>Critiques publiées : <strong><?= $nbCritiques ?></strong></li>
        <li>Note moyenne donnée :
            <strong><?= $noteMoyenne !== null ? $noteMoyenne . ' / 5' : '-' ?></strong></li>
        <li>Likes reçus : <strong><?= (int) $totalLikes ?></strong></li>
    </ul>

    <p><a href="critique_form.php">+ Écrire une nouvelle critique</a></p>

    <h2>Mes critiques</h2>

    <?php if ($nbCritiques === 0): ?>
        <p>Tu n'as pas encore publié de critique.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Titre</th><th>Album</th><th>Artiste</th><th>Genres</th>
                <th>Note</th><th>Likes</th><th>Date</th><th>Actions</th>
            </tr>
            <?php foreach ($critiques as $c): ?>
                <tr>
                    <!-- htmlspecialchars : protège contre l'injection de HTML/JS (XSS) -->
                    <td>
                        <?= htmlspecialchars($c['titre']) ?>
                        <?= $c['epingle'] ? '(épinglée)' : '' ?>
                    </td>
                    <td><?= htmlspecialchars($c['album']) ?></td>
                    <td><?= htmlspecialchars($c['artiste']) ?></td>
                    <td><?= htmlspecialchars($c['genres'] ?? '') ?></td>
                    <td><?= (int) $c['note'] ?> / 5</td>
                    <td><?= (int) $c['nb_likes'] ?></td>
                    <td><?= htmlspecialchars($c['date_creation']) ?></td>
                    <td>
                        <!-- Modifier : simple lien (GET), on passe l'id dans l'URL -->
                        <a href="critique_modifier.php?id=<?= (int) $c['id'] ?>">Modifier</a>

                        <!-- Supprimer : formulaire POST, avec confirmation -->
                        <form method="post" action="critique_supprimer.php" style="display:inline;"
                              onsubmit="return confirm('Supprimer définitivement cette critique ?');">
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit" style="color:red;">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>