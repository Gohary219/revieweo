<?php
/**
 * vues/admin/dashboard.php — VUE : tableau de bord de l'administrateur
 * Auteur : David MOUPAYA LAFOUMOU — Contrôleur : admin/dashboard.php
 * Variables reçues : $nbCritiques, $nbUsers, $nbGenres, $nbComments.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var int $nbCritiques */
/** @var int $nbUsers */
/** @var int $nbGenres */
/** @var int $nbComments */
?>
<h2 class="mb-4">Tableau de bord Administrateur</h2>

<!-- data-compter : asset/app.js fait défiler les chiffres -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-dark shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase text-warning">Critiques</h6>
                <p class="display-5 fw-bold mb-2" data-compter="<?= $nbCritiques ?>"><?= $nbCritiques ?></p>
                <a href="critiques.php" class="btn btn-sm btn-outline-light">Gérer & Épingler</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-primary shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase">Utilisateurs</h6>
                <p class="display-5 fw-bold mb-2" data-compter="<?= $nbUsers ?>"><?= $nbUsers ?></p>
                <a href="utilisateurs.php" class="btn btn-sm btn-outline-light">Gérer les rôles</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase">Genres musicaux</h6>
                <p class="display-5 fw-bold mb-2" data-compter="<?= $nbGenres ?>"><?= $nbGenres ?></p>
                <a href="genres.php" class="btn btn-sm btn-outline-light">Gérer les genres</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-secondary shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase">Commentaires</h6>
                <p class="display-5 fw-bold mb-2" data-compter="<?= $nbComments ?>"><?= $nbComments ?></p>
                <a href="critiques.php#commentaires" class="btn btn-sm btn-outline-light">Modérer</a>
            </div>
        </div>
    </div>
</div>
