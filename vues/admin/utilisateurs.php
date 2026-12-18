<?php
/**
 * vues/admin/utilisateurs.php — VUE : liste des membres, changement de rôle, suppression
 * Auteur : David MOUPAYA LAFOUMOU — Contrôleur : admin/utilisateurs.php
 * Variables reçues : $users, $roles (numéro => libellé), $currentAdminId (l'admin connecté).
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $users */
/** @var array $roles */
/** @var int $currentAdminId */
?>
<h2 class="mb-4"><i class="bi bi-people-fill me-2"></i>Gestion des Utilisateurs</h2>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Membres inscrits (<?= count($users) ?>)</span>
        <small class="text-muted">3 = Admin | 2 = Critique | 1 = Utilisateur | 0 = Banni</small>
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
                <?php
                    $idUser = (int) $u['id_user'];
                    $estMoi = $idUser === $currentAdminId; // l'admin ne peut pas se modifier lui-même
                ?>
                <tr>
                    <td>#<?= $idUser ?></td>
                    <td class="fw-semibold">
                        <?= e($u['pseudo']) ?>
                        <?php if ($estMoi): ?><span class="badge bg-info text-dark ms-1">Vous</span><?php endif; ?>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= (int) $u['nb_critiques'] ?></span></td>
                    <td>
                        <form method="post" class="d-flex gap-2 align-items-center">
                            <input type="hidden" name="action" value="changer_role">
                            <input type="hidden" name="id_user" value="<?= $idUser ?>">
                            <select name="role" class="form-select form-select-sm" style="width: 150px;" <?= $estMoi ? 'disabled' : '' ?>
                                    aria-label="Rôle de <?= e($u['pseudo']) ?>">
                                <?php foreach ($roles as $numero => $libelle): ?>
                                    <option value="<?= $numero ?>" <?= (int) $u['role'] === $numero ? 'selected' : '' ?>><?= $numero ?> - <?= $libelle ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!$estMoi): ?>
                                <button type="submit" class="btn btn-sm btn-outline-primary">OK</button>
                            <?php endif; ?>
                        </form>
                    </td>
                    <td class="text-end">
                        <?php if (!$estMoi): ?>
                            <form method="post" class="d-inline"
                                  onsubmit="return confirm('Supprimer définitivement cet utilisateur et toutes ses critiques ?');">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id_user" value="<?= $idUser ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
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
