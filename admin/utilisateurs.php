<?php
require_once '../config/auth_admin.php';
require_once '../config/db.php';

$message = '';
$erreur = '';
$currentAdminId = (int)$_SESSION['user']['id_user'];

// 1. MODIFIER LE RÔLE D'UN UTILISATEUR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_role'])) {
    $idUser = (int)($_POST['id_user'] ?? 0);
    $nouveauRole = (int)($_POST['role'] ?? 3);

    if ($idUser === $currentAdminId) {
        $erreur = "Sécurité : Vous ne pouvez pas modifier votre propre rôle.";
    } elseif (in_array($nouveauRole, [0, 1, 2, 3], true)) {
        $stmt = $pdo->prepare("UPDATE user SET role = :role WHERE id_user = :id");
        $stmt->execute(['role' => $nouveauRole, 'id' => $idUser]);
        $message = "Le rôle de l'utilisateur a bien été mis à jour.";
    }
}

// 2. SUPPRIMER UN UTILISATEUR
if (isset($_GET['supprimer'])) {
    $idUser = (int)$_GET['supprimer'];
    if ($idUser === $currentAdminId) {
        $erreur = "Sécurité : Vous ne pouvez pas supprimer votre propre compte.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM user WHERE id_user = :id");
        $stmt->execute(['id' => $idUser]);
        header("Location: utilisateurs.php?deleted=1");
        exit;
    }
}

if (isset($_GET['deleted'])) {
    $message = "Utilisateur supprimé avec succès.";
}

// 3. RÉCUPÉRER TOUS LES UTILISATEURS + LEUR NOMBRE DE CRITIQUES
$users = $pdo->query("
    SELECT u.id_user, u.pseudo, u.email, u.role, COUNT(c.id_critique) AS nb_critiques
    FROM user u
    LEFT JOIN critique c ON u.id_user = c.id_user
    GROUP BY u.id_user
    ORDER BY u.role ASC, u.id_user DESC
")->fetchAll();

require_once 'header_admin.php';
?>

<h2 class="mb-4"><i class="bi bi-people-fill me-2"></i>Gestion des Utilisateurs</h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>
<?php if ($erreur): ?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Membres inscrits (<?= count($users) ?>)</span>
        <small class="text-muted">1 = Admin | 2 = Critique | 3 = Membre | 0 = Banni</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Pseudo</th>
                    <th>Email</th>
                    <th>Critiques</th>
                    <th>Rôle / Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= $u['id_user'] ?></td>
                    <td class="fw-semibold">
                        <?= htmlspecialchars($u['pseudo']) ?>
                        <?php if ((int)$u['id_user'] === $currentAdminId): ?>
                            <span class="badge bg-info text-dark ms-1">Vous</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= $u['nb_critiques'] ?></span></td>
                    <td>
                        <form method="POST" class="d-flex gap-2 align-items-center">
                            <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
                            <select name="role" class="form-select form-select-sm" style="width: 150px;" <?= ((int)$u['id_user'] === $currentAdminId) ? 'disabled' : '' ?>>
                                <option value="1" <?= (int)$u['role'] === 1 ? 'selected' : '' ?>>1 - Admin</option>
                                <option value="2" <?= (int)$u['role'] === 2 ? 'selected' : '' ?>>2 - Critique</option>
                                <option value="3" <?= (int)$u['role'] === 3 ? 'selected' : '' ?>>3 - Utilisateur</option>
                                <option value="0" <?= (int)$u['role'] === 0 ? 'selected' : '' ?>>0 - Banni</option>
                            </select>
                            <?php if ((int)$u['id_user'] !== $currentAdminId): ?>
                                <button type="submit" name="changer_role" class="btn btn-sm btn-outline-primary">OK</button>
                            <?php endif; ?>
                        </form>
                    </td>
                    <td class="text-end">
                        <?php if ((int)$u['id_user'] !== $currentAdminId): ?>
                            <a href="utilisateurs.php?supprimer=<?= $u['id_user'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer définitivement cet utilisateur et toutes ses critiques ?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>