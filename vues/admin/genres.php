<?php
/**
 * vues/admin/genres.php — VUE : ajout, renommage et suppression des genres
 * Auteur : David MOUPAYA LAFOUMOU — Contrôleur : admin/genres.php
 * Variable reçue : $genres (avec le nombre de critiques de chaque genre).
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $genres */
?>
<h2 class="mb-4"><i class="bi bi-music-note-list me-2"></i>Gestion des Genres Musicaux</h2>

<div class="row">
    <!-- Formulaire d'ajout -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Ajouter un genre</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="action" value="ajouter">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom du genre (ex: Afrobeat, Trap...)</label>
                        <input type="text" class="form-control" id="nom" name="nom" required maxlength="<?= GENRE_MAX ?>">
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des genres : le nom est modifiable directement dans le tableau -->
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
                        <?php $idGenre = (int) $g['id_categorie']; ?>
                        <tr>
                            <td>#<?= $idGenre ?></td>
                            <td>
                                <form method="post" class="d-flex gap-2">
                                    <input type="hidden" name="action" value="renommer">
                                    <input type="hidden" name="id_categorie" value="<?= $idGenre ?>">
                                    <input type="text" name="nom" value="<?= e($g['nom']) ?>" class="form-control form-control-sm"
                                           required maxlength="<?= GENRE_MAX ?>" aria-label="Nom du genre">
                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Enregistrer">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                            </td>
                            <td><span class="badge bg-secondary"><?= (int) $g['nb_critiques'] ?></span></td>
                            <td class="text-end">
                                <form method="post" class="d-inline" onsubmit="return confirm('Supprimer ce genre ?');">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id_categorie" value="<?= $idGenre ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (!$genres): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Aucun genre enregistré.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
