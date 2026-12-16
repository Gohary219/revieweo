<?php
/**
 * admin/header_admin.php — En-tête de l'espace administrateur
 * Auteur : David MOUPAYA LAFOUMOU
 *
 * Inclus par chaque page admin APRÈS son traitement PHP (après auth_admin.php).
 * Contient le <head> (Bootstrap + icônes + CSS du projet) et la barre de navigation admin.
 * Ouvre un <div class="container"> qui est refermé en bas de chaque page admin.
 *
 * [Intégration] Modifications du chef de projet :
 *  - chemin du CSS corrigé : le fichier est dans asset/style.css (et non assets/css/) ;
 *  - "Retour au site" pointe vers accueil.php ;
 *  - ajout du pseudo de l'admin connecté et d'un bouton Déconnexion ;
 *  - le lien du menu de la page actuelle est mis en surbrillance ;
 *  - thème rétro 70s : polices du site, mode clair / sombre choisi sur le site public
 *    (même réglage enregistré dans le navigateur), script asset/app.js pour les
 *    compteurs animés et les notifications.
 */
$pageAdmin = basename($_SERVER['SCRIPT_NAME'] ?? '');

// Renvoie la classe "active" si $fichier est la page affichée
function actifAdmin(string $fichier, string $pageAdmin): string
{
    return $fichier === $pageAdmin ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Revieweo</title>
    <!-- [Intégration] même thème (clair / sombre) que le reste du site -->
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
    <!-- [Intégration] compteurs animés et notifications (defer : exécuté après le chargement de la page) -->
    <script src="../asset/app.js" defer></script>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icônes Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body class="bg-light" data-base="..">
<!-- Zone des notifications utilisée par asset/app.js -->
<div class="zone-toasts" id="zone-toasts" aria-live="polite"></div>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="bi bi-vinyl-fill text-warning me-2"></i>Revieweo <span class="badge bg-warning text-dark">Admin</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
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
                    <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars(pseudoActuel()) ?>
                </span>
                <a href="../accueil.php" class="btn btn-outline-light btn-sm">Retour au site</a>
                <a href="../deconnexion.php" class="btn btn-outline-warning btn-sm">Déconnexion</a>
            </div>
        </div>
    </div>
</nav>
<div class="container">
