<?php
/**
 * admin/genres.php
 * Auteur : David MOUPAYA LAFOUMOU
 * Gestion des genres musicaux (catégories) : ajouter, renommer, supprimer.
 * Page réservée à l'administrateur (rôle 3).
 *
 * [Intégration] config/auth_admin.php vérifie le rôle ET charge la connexion à la base ($pdo) :
 * l'ancien require de config/db.php n'est plus nécessaire. Chemins écrits avec __DIR__
 * pour fonctionner quel que soit le dossier d'où la page est appelée.
 */
require_once __DIR__ . '/../config/auth_admin.php'; // protection admin + $pdo

$message = '';
$erreur = '';

// 1. AJOUTER UN GENRE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_genre'])) {
    $nom = trim($_POST['nom'] ?? '');
    if (!empty($nom)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categorie (nom) VALUES (:nom)");
            $stmt->execute(['nom' => $nom]);
            $message = "Le genre « " . htmlspecialchars($nom) . " » a bien été ajouté.";
        } catch (PDOException $e) {
            $erreur = "Ce genre existe déjà.";
        }
    } else {
        $erreur = "Le nom du genre ne peut pas être vide.";
    }
}

// 2. MODIFIER UN GENRE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_genre'])) {
    $id = (int)($_POST['id_categorie'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    if ($id > 0 && !empty($nom)) {
        try {
            $stmt = $pdo->prepare("UPDATE categorie SET nom = :nom WHERE id_categorie = :id");
            $stmt->execute(['nom' => $nom, 'id' => $id]);
            $message = "Le genre a bien été modifié.";
        } catch (PDOException $e) {
            $erreur = "Impossible de modifier (ce nom est peut-être déjà utilisé).";
        }
    }
}

// 3. SUPPRIMER UN GENRE
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM categorie WHERE id_categorie = :id");
    $stmt->execute(['id' => $id]);
    header("Location: genres.php?deleted=1");
    exit;
}

if (isset($_GET['deleted'])) {
    $message = "Le genre a été supprimé.";
}

// 4. RÉCUPÉRER TOUS LES GENRES
$genres = $pdo->query("SELECT c.*, COUNT(a.id_critique) AS nb_critiques 
                       FROM categorie c 
                       LEFT JOIN appartenir a ON c.id_categorie = a.id_categorie 
                       GROUP BY c.id_categorie 
                       ORDER BY c.nom ASC")->fetchAll();

require_once 'header_admin.php';
?>

<h2 class="mb-4"><i class="bi bi-music-note-list me-2"></i>Gestion des Genres Musicaux</h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>
<?php if ($erreur): ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php endif; ?>

<div class="row">
    <!-- Formulaire d'ajout -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Ajouter un genre</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom du genre (ex: Afrobeat, Trap...)</label>
                        <input type="text" class="form-control" id="nom" name="nom" required maxlength="50">
                    </div>
                    <button type="submit" name="ajouter_genre" class="btn btn-warning w-100 fw-bold">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des genres existants -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Genres enregistrés (<?= count($genres) ?>)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nom du genre</th>
                            <th>Critiques liées</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($genres as $g): ?>
                        <tr>
                            <td>#<?= $g['id_categorie'] ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id_categorie" value="<?= $g['id_categorie'] ?>">
                                    <input type="text" name="nom" value="<?= htmlspecialchars($g['nom']) ?>" class="form-control form-control-sm" required>
                                    <button type="submit" name="modifier_genre" class="btn btn-sm btn-outline-primary" title="Enregistrer">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                            </td>
                            <td><span class="badge bg-secondary"><?= $g['nb_critiques'] ?></span></td>
                            <td class="text-end">
                                <a href="genres.php?supprimer=<?= $g['id_categorie'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Supprimer ce genre ?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($genres)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Aucun genre enregistré.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div> <!-- Fin container -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>