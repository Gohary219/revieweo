<?php
/**
 * vues/gabarit/entete_admin.php — VUE : haut des pages de l'espace administrateur
 * Auteur : David MOUPAYA LAFOUMOU
 *
 * Affiché par afficherVue(..., 'admin') avant la vue de la page admin.
 * Contient le <head> (Bootstrap, icônes, CSS du projet), la barre de navigation admin
 * et les messages flash. Ouvre un <div class="container"> refermé par pied_admin.php.
 *
 * [Intégration] Le thème clair / sombre choisi sur le site public s'applique aussi ici
 * (même réglage gardé dans le navigateur), et asset/app.js anime les compteurs et
 * affiche les notifications.
 */
$pageAdmin = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($titrePage ?? 'Administration') . ' – Admin Revieweo') ?></title>
    <script>
        (function () {
            var choix = localStorage.getItem('revieweo-theme');
            if (!choix) choix = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', choix);
            document.documentElement.classList.add('js');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Shrikhand&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/asset/style.css">
</head>
<body class="bg-light" data-base="<?= e(BASE_URL) ?>">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="bi bi-vinyl-fill text-warning me-2"></i>Revieweo <span class="badge bg-warning text-dark">Admin</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                aria-controls="adminNav" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link<?= actifAdmin('dashboard.php', $pageAdmin) ?>" href="dashboard.php">Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link<?= actifAdmin('critiques.php', $pageAdmin) ?>" href="critiques.php">Critiques & Modération</a></li>
                <li class="nav-item"><a class="nav-link<?= actifAdmin('utilisateurs.php', $pageAdmin) ?>" href="utilisateurs.php">Utilisateurs</a></li>
                <li class="nav-item"><a class="nav-link<?= actifAdmin('genres.php', $pageAdmin) ?>" href="genres.php">Genres (Catégories)</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <span class="navbar-text text-light small">
                    <i class="bi bi-person-circle me-1"></i><?= e(pseudoActuel()) ?>
                </span>
                <a href="<?= BASE_URL ?>/accueil.php" class="btn btn-outline-light btn-sm">Retour au site</a>
                <a href="<?= BASE_URL ?>/deconnexion.php" class="btn btn-outline-warning btn-sm">Déconnexion</a>
            </div>
        </div>
    </div>
</nav>
<div class="container">
<?php require RACINE . '/vues/partiels/messages.php'; ?>
