<?php
/**
 * admin/critiques.php
 * Auteur : David MOUPAYA LAFOUMOU
 * Gestion de toutes les critiques (épingler, modifier, supprimer) et modération des commentaires.
 * Page réservée à l'administrateur (rôle 3).
 *
 * [Intégration] config/auth_admin.php vérifie le rôle ET charge la connexion à la base ($pdo) :
 * l'ancien require de config/db.php n'est plus nécessaire. Chemins écrits avec __DIR__
 * pour fonctionner quel que soit le dossier d'où la page est appelée.
 */
require_once __DIR__ . '/../config/auth_admin.php'; // protection admin + $pdo

$message = '';

// 1. ÉPINGLER / DÉSÉPINGLER UNE CRITIQUE 
if (isset($_GET['epingler'])) {
    $idCritique = (int)$_GET['epingler'];
    // Inverse la valeur booléenne actuelle (TRUE -> FALSE, FALSE -> TRUE)
    $stmt = $pdo->prepare("UPDATE critique SET epingle = NOT epingle WHERE id_critique = :id");
    $stmt->execute(['id' => $idCritique]);
    header("Location: critiques.php?msg=epingle");
    exit;
}

// 2. SUPPRIMER UNE CRITIQUE
if (isset($_GET['supprimer_critique'])) {
    $idCritique = (int)$_GET['supprimer_critique'];
    $stmt = $pdo->prepare("DELETE FROM critique WHERE id_critique = :id");
    $stmt->execute(['id' => $idCritique]);
    header("Location: critiques.php?msg=critique_deleted");
    exit;
}

// 3. SUPPRIMER UN COMMENTAIRE (Modération)
if (isset($_GET['supprimer_commentaire'])) {
    $idCom = (int)$_GET['supprimer_commentaire'];
    $stmt = $pdo->prepare("DELETE FROM commentaire WHERE id_commentaire = :id");
    $stmt->execute(['id' => $idCom]);
    header("Location: critiques.php?msg=com_deleted");
    exit;
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'epingle') $message = "Statut d'épinglage mis à jour.";
    if ($_GET['msg'] === 'critique_deleted') $message = "Critique supprimée.";
    if ($_GET['msg'] === 'com_deleted') $message = "Commentaire modéré (supprimé).";
}

// 4. RÉCUPÉRER TOUTES LES CRITIQUES (épinglées en premier)
$critiques = $pdo->query("
    SELECT c.*, u.pseudo,
           GROUP_CONCAT(cat.nom SEPARATOR ', ') AS genres,
           (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes
    FROM critique c
    JOIN user u ON c.id_user = u.id_user
    LEFT JOIN appartenir a ON c.id_critique = a.id_critique
    LEFT JOIN categorie cat ON a.id_categorie = cat.id_categorie
    GROUP BY c.id_critique
    ORDER BY c.epingle DESC, c.date_creation DESC
")->fetchAll();

// 5. RÉCUPÉRER LES COMMENTAIRES POUR MODÉRATION
$commentaires = $pdo->query("
    SELECT com.*, u.pseudo, c.titre AS titre_critique
    FROM commentaire com
    LEFT JOIN user u ON com.id_user = u.id_user
    LEFT JOIN critique c ON com.id_critique = c.id_critique
    ORDER BY com.date_creation DESC
")->fetchAll();

require_once 'header_admin.php';
?>

<h2 class="mb-4"><i class="bi bi-shield-check me-2"></i>Critiques & Modération des Contenus</h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<!-- SECTION 1 : CRITIQUES -->
<div class="card shadow-sm mb-5">
    <div class="card-header bg-dark text-white fw-bold">
        Toutes les critiques (<?= count($critiques) ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>État</th>
                    <th>Titre / Album</th>
                    <th>Artiste</th>
                    <th>Genre(s)</th>
                    <th>Auteur</th>
                    <th>Note</th>
                    <th>Likes</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($critiques as $c): ?>
                <tr class="<?= $c['epingle'] ? 'table-warning' : '' ?>">
                    <td>
                        <?php if ($c['epingle']): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill"></i> Épinglée</span>
                        <?php else: ?>
                            <span class="badge bg-light text-muted border">Standard</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($c['titre']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($c['album']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($c['artiste']) ?></td>
                    <td><small><?= htmlspecialchars($c['genres'] ?? 'Aucun') ?></small></td>
                    <td><?= htmlspecialchars($c['pseudo']) ?></td>
                    <td><span class="badge bg-primary"><?= $c['note'] ?>/5</span></td>
                    <td><i class="bi bi-heart-fill text-danger"></i> <?= $c['nb_likes'] ?></td>
                    <td class="text-end text-nowrap">
                        <a href="critiques.php?epingler=<?= $c['id_critique'] ?>" 
                           class="btn btn-sm <?= $c['epingle'] ? 'btn-warning' : 'btn-outline-warning' ?>"
                           title="Épingler / Désépingler">
                            <i class="bi bi-pin-angle"></i>
                        </a>
                        <!-- [Intégration] Voir et Modifier : l'admin peut modifier n'importe quelle
                             critique (cahier des charges 5.4) via la page de Meloïca -->
                        <a href="../critique.php?id=<?= $c['id_critique'] ?>"
                           class="btn btn-sm btn-outline-secondary" title="Voir">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="../critique_modifier.php?id=<?= $c['id_critique'] ?>"
                           class="btn btn-sm btn-outline-primary" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="critiques.php?supprimer_critique=<?= $c['id_critique'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Supprimer définitivement cette critique ?');"
                           title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($critiques)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-3">Aucune critique publiée.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SECTION 2 : MODÉRATION DES COMMENTAIRES -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-chat-left-text me-2"></i>Modération des Commentaires (<?= count($commentaires) ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Auteur</th>
                    <th>Critique concernée</th>
                    <th>Contenu du commentaire</th>
                    <th>Date</th>
                    <th class="text-end">Modérer</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commentaires as $com): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($com['pseudo'] ?? 'Anonyme') ?></td>
                    <td><small class="text-muted"><?= htmlspecialchars($com['titre_critique'] ?? 'Supprimée') ?></small></td>
                    <td><?= htmlspecialchars($com['contenu']) ?></td>
                    <td><small><?= date('d/m/Y H:i', strtotime($com['date_creation'])) ?></small></td>
                    <td class="text-end">
                        <a href="critiques.php?supprimer_commentaire=<?= $com['id_commentaire'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer ce commentaire ?');">
                            <i class="bi bi-x-circle me-1"></i>Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($commentaires)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Aucun commentaire à modérer.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>