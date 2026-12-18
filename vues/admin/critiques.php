<?php
/**
 * vues/admin/critiques.php — VUE : tableau des critiques et modération des commentaires
 * Auteur : David MOUPAYA LAFOUMOU — Contrôleur : admin/critiques.php
 * Variables reçues : $critiques, $commentaires.
 *
 * Chaque bouton d'action est un petit formulaire POST (action + id), voir le contrôleur.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $critiques */
/** @var array $commentaires */
?>
<h2 class="mb-4"><i class="bi bi-shield-check me-2"></i>Critiques & Modération des Contenus</h2>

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
                <?php $idCritique = (int) $c['id_critique']; ?>
                <tr class="<?= $c['epingle'] ? 'table-warning' : '' ?>">
                    <td>
                        <?php if ($c['epingle']): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill"></i> Épinglée</span>
                        <?php else: ?>
                            <span class="badge bg-light text-muted border">Standard</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= e($c['titre']) ?></strong><br>
                        <small class="text-muted"><?= e($c['album']) ?></small>
                    </td>
                    <td><?= e($c['artiste']) ?></td>
                    <td><small><?= e($c['genres'] ?? 'Aucun') ?></small></td>
                    <td><?= e($c['pseudo']) ?></td>
                    <td><span class="badge bg-primary"><?= (int) $c['note'] ?>/5</span></td>
                    <td><i class="bi bi-heart-fill text-danger"></i> <?= (int) $c['nb_likes'] ?></td>
                    <td class="text-end text-nowrap">
                        <form method="post" class="d-inline">
                            <input type="hidden" name="action" value="epingler">
                            <input type="hidden" name="id" value="<?= $idCritique ?>">
                            <button type="submit" class="btn btn-sm <?= $c['epingle'] ? 'btn-warning' : 'btn-outline-warning' ?>"
                                    title="Épingler / Désépingler">
                                <i class="bi bi-pin-angle"></i>
                            </button>
                        </form>
                        <a href="<?= BASE_URL ?>/critique.php?id=<?= $idCritique ?>"
                           class="btn btn-sm btn-outline-secondary" title="Voir">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/critique_modifier.php?id=<?= $idCritique ?>"
                           class="btn btn-sm btn-outline-primary" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer définitivement cette critique ?');">
                            <input type="hidden" name="action" value="supprimer_critique">
                            <input type="hidden" name="id" value="<?= $idCritique ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$critiques): ?>
                    <tr><td colspan="8" class="text-center text-muted py-3">Aucune critique publiée.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SECTION 2 : MODÉRATION DES COMMENTAIRES -->
<div class="card shadow-sm mb-4" id="commentaires">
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
                    <td class="fw-semibold"><?= e($com['pseudo']) ?></td>
                    <td><small class="text-muted"><?= e($com['titre_critique']) ?></small></td>
                    <td><?= e($com['contenu']) ?></td>
                    <td><small><?= date('d/m/Y H:i', strtotime($com['date_creation'])) ?></small></td>
                    <td class="text-end">
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer ce commentaire ?');">
                            <input type="hidden" name="action" value="supprimer_commentaire">
                            <input type="hidden" name="id" value="<?= (int) $com['id_commentaire'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-x-circle me-1"></i>Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$commentaires): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Aucun commentaire à modérer.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
