<?php
require_once '../config/auth_admin.php';
require_once '../config/db.php';

// Statistiques globales
$nbUsers      = $pdo->query("SELECT COUNT(*) FROM user")->fetchColumn();
$nbCritiques  = $pdo->query("SELECT COUNT(*) FROM critique")->fetchColumn();
$nbGenres     = $pdo->query("SELECT COUNT(*) FROM categorie")->fetchColumn();
$nbComments   = $pdo->query("SELECT COUNT(*) FROM commentaire")->fetchColumn();

require_once 'header_admin.php';
?>

<h2 class="mb-4">Tableau de bord Administrateur</h2>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-dark shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase text-warning">Critiques</h6>
                <p class="display-5 fw-bold mb-2"><?= $nbCritiques ?></p>
                <a href="critiques.php" class="btn btn-sm btn-outline-light">Gérer & Épingler</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-primary shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase">Utilisateurs</h6>
                <p class="display-5 fw-bold mb-2"><?= $nbUsers ?></p>
                <a href="utilisateurs.php" class="btn btn-sm btn-outline-light">Gérer les rôles</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase">Genres musicaux</h6>
                <p class="display-5 fw-bold mb-2"><?= $nbGenres ?></p>
                <a href="genres.php" class="btn btn-sm btn-outline-light">Gérer les genres</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-secondary shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase">Commentaires</h6>
                <p class="display-5 fw-bold mb-2"><?= $nbComments ?></p>
                <a href="critiques.php" class="btn btn-sm btn-outline-light">Modérer</a>
            </div>
        </div>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>