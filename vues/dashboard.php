<?php
/**
 * vues/dashboard.php — VUE : tableau de bord du critique
 * Auteure : Meloïca MPEMBA — Contrôleur : dashboard.php
 * Variables reçues : $critiques, $nbCritiques, $totalLikes, $noteMoyenne (null si aucune critique).
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $critiques */
/** @var int $nbCritiques */
/** @var int $totalLikes */
/** @var ?float $noteMoyenne */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h1 class="titre-groovy mb-0"><i class="bi bi-speedometer2 me-2"></i>Mon tableau de bord</h1>
    <a href="critique_form.php" class="btn btn-warning fw-bold">
        <i class="bi bi-plus-circle me-1"></i>Écrire une nouvelle critique
    </a>
</div>

<!-- Statistiques : data-compter fait défiler les chiffres (asset/app.js) -->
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
                <?php if ($noteMoyenne !== null): ?>
                    <p class="display-6 fw-bold mb-0" data-compter="<?= number_format($noteMoyenne, 1, '.', '') ?>" data-suffixe=" / 5"><?= $noteMoyenne ?> / 5</p>
                <?php else: ?>
                    <p class="display-6 fw-bold mb-0">-</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-danger shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase">Likes reçus</h2>
                <p class="display-6 fw-bold mb-0" data-compter="<?= $totalLikes ?>"><?= $totalLikes ?></p>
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
                    <?php $idCritique = (int) $c['id_critique']; ?>
                    <tr>
                        <td class="fw-semibold">
                            <?= e($c['titre']) ?>
                            <?php if ($c['epingle']): ?><span class="badge bg-warning text-dark ms-1">📌 épinglée</span><?php endif; ?>
                        </td>
                        <td><?= e($c['album']) ?></td>
                        <td><?= e($c['artiste']) ?></td>
                        <td><small><?= e($c['genres'] ?? '') ?></small></td>
                        <td><span class="badge bg-primary"><?= (int) $c['note'] ?> / 5</span></td>
                        <td><?= (int) $c['nb_likes'] ?></td>
                        <td><?= date('d/m/Y', strtotime($c['date_creation'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="critique.php?id=<?= $idCritique ?>" class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="critique_modifier.php?id=<?= $idCritique ?>" class="btn btn-sm btn-outline-primary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <!-- Supprimer : formulaire POST (jamais un simple lien), avec confirmation -->
                            <form method="post" action="critique_supprimer.php" class="d-inline"
                                  onsubmit="return confirm('Supprimer définitivement cette critique ?');">
                                <input type="hidden" name="id" value="<?= $idCritique ?>">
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
