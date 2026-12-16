<?php
/**
 * dashboard.php — Tableau de bord du critique
 * Auteure : Meloïca MPEMBA
 *
 * Rôle : tableau de bord du critique (rôle 2) ou de l'admin (rôle 3).
 * Il affiche (cahier des charges 5.3) :
 *   - des statistiques : nombre de critiques, note moyenne, likes reçus ;
 *   - la liste de SES critiques avec les actions Voir / Modifier / Supprimer.
 * Tables utilisées : critique, appartenir, categorie, liker.
 *
 * [Intégration] Modifications du chef de projet :
 *  - requêtes adaptées au script SQL commun de Matthias (revieweo.sql) :
 *      critique.id          -> critique.id_critique
 *      categorie.id         -> categorie.id_categorie
 *      critique_categorie   -> appartenir
 *      `like`               -> liker
 *  - require_once + constante ROLE_CRITIQUE au lieu du chiffre 2 ;
 *  - mise en forme Bootstrap (cartes de statistiques, tableau) + header et footer communs ;
 *  - date affichée au format français (jj/mm/aaaa).
 *  - thème rétro : chiffres des statistiques animés (attribut data-compter lu par asset/app.js).
 */

require_once __DIR__ . '/includes/auth.php'; // session + connexion PDO ($pdo) + fonctions de protection

exigerRole(ROLE_CRITIQUE); // réservé aux critiques (2) et aux admins (3)

// Une seule requête récupère toutes les critiques de l'utilisateur connecté.
// Les deux sous-requêtes calculent pour chaque critique :
//   - nb_likes : le nombre de lignes dans la table liker
//   - genres   : les noms des genres, regroupés dans un texte ("Rap, Jazz")
$stmt = $pdo->prepare(
    'SELECT c.id_critique, c.titre, c.album, c.artiste, c.note, c.date_creation, c.epingle,
            (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes,
            (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR \', \')
               FROM appartenir a
               JOIN categorie cat ON cat.id_categorie = a.id_categorie
              WHERE a.id_critique = c.id_critique) AS genres
       FROM critique c
      WHERE c.id_user = ?
      ORDER BY c.date_creation DESC, c.id_critique DESC'
);
$stmt->execute([userId()]); // userId() vient de includes/auth.php
$critiques = $stmt->fetchAll();

// Statistiques calculées en PHP à partir de la liste récupérée
$nbCritiques = count($critiques);
$totalLikes  = array_sum(array_column($critiques, 'nb_likes'));
$noteMoyenne = $nbCritiques > 0
    ? round(array_sum(array_column($critiques, 'note')) / $nbCritiques, 1)
    : null; // pas de moyenne s'il n'y a aucune critique

$titrePage = 'Mon tableau de bord';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h1 class="titre-groovy mb-0" style="color: var(--orange)"><i class="bi bi-speedometer2 me-2"></i>Mon tableau de bord</h1>
    <a href="critique_form.php" class="btn btn-warning fw-bold">
        <i class="bi bi-plus-circle me-1"></i>Écrire une nouvelle critique
    </a>
</div>

<?php if (isset($_GET['supprime'])): ?>
    <div class="alert alert-success" data-toast="ok">La critique a bien été supprimée.</div>
<?php endif; ?>

<!-- Statistiques -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-bg-dark shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-warning">Critiques publiées</h2>
                <p class="display-6 fw-bold mb-0" data-compter="<?= $nbCritiques ?>"><?= $nbCritiques ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-primary shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase">Note moyenne donnée</h2>
                <p class="display-6 fw-bold mb-0"<?= $noteMoyenne !== null ? ' data-compter="' . number_format($noteMoyenne, 1, '.', '') . '" data-suffixe=" / 5"' : '' ?>><?= $noteMoyenne !== null ? $noteMoyenne . ' / 5' : '-' ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-danger shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase">Likes reçus</h2>
                <p class="display-6 fw-bold mb-0" data-compter="<?= (int) $totalLikes ?>"><?= (int) $totalLikes ?></p>
            </div>
        </div>
    </div>
</div>

<h2 class="h4 mb-3">Mes critiques</h2>

<?php if ($nbCritiques === 0): ?>
    <p class="text-muted">Tu n'as pas encore publié de critique.</p>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Titre</th><th>Album</th><th>Artiste</th><th>Genres</th>
                        <th>Note</th><th>Likes</th><th>Date</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($critiques as $c): ?>
                    <tr>
                        <!-- htmlspecialchars : protège contre l'injection de HTML/JS (XSS) -->
                        <td class="fw-semibold">
                            <?= htmlspecialchars($c['titre']) ?>
                            <?php if ($c['epingle']): ?><span class="badge bg-warning text-dark ms-1">📌 épinglée</span><?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($c['album']) ?></td>
                        <td><?= htmlspecialchars($c['artiste']) ?></td>
                        <td><small><?= htmlspecialchars($c['genres'] ?? '') ?></small></td>
                        <td><span class="badge bg-primary"><?= (int) $c['note'] ?> / 5</span></td>
                        <td><?= (int) $c['nb_likes'] ?></td>
                        <td><?= date('d/m/Y', strtotime($c['date_creation'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="critique.php?id=<?= (int) $c['id_critique'] ?>" class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <!-- Modifier : simple lien (GET), on passe l'id dans l'URL -->
                            <a href="critique_modifier.php?id=<?= (int) $c['id_critique'] ?>" class="btn btn-sm btn-outline-primary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <!-- Supprimer : formulaire POST, avec confirmation -->
                            <form method="post" action="critique_supprimer.php" class="d-inline"
                                  onsubmit="return confirm('Supprimer définitivement cette critique ?');">
                                <input type="hidden" name="id" value="<?= (int) $c['id_critique'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
