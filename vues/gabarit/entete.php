<?php
/**
 * vues/gabarit/entete.php — VUE : haut de toutes les pages publiques
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * Affiché par afficherVue() (includes/controleur.php) avant la vue de la page.
 * Contient le <head>, la barre de navigation (qui s'adapte au rôle) et les messages flash.
 * Variable reçue : $titrePage (facultative) pour le titre de l'onglet.
 *
 * Thème « rétro vinyle 70s » :
 *   - polices Google : Shrikhand (titres), Fraunces (sous-titres), DM Sans (texte) ;
 *   - mode clair / sombre gardé dans le navigateur (localStorage). Le petit script du
 *     <head> l'applique AVANT l'affichage, sinon la page clignoterait en blanc en mode sombre.
 */

// Page actuelle, pour surligner le bon lien du menu (lienMenu() est dans includes/design.php)
$pageActuelle = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($titrePage) ? $titrePage . ' – Revieweo' : 'Revieweo – le disquaire des critiques') ?></title>

    <!-- Thème clair / sombre appliqué tout de suite (avant l'affichage de la page) -->
    <script>
        (function () {
            var choix = localStorage.getItem('revieweo-theme');
            if (!choix) choix = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', choix);
            document.documentElement.classList.add('js'); // le JavaScript fonctionne (utile au CSS)
        })();
    </script>

    <!-- Polices rétro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Shrikhand&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 + icônes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Styles du projet -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/asset/style.css">
</head>
<!-- data-base : adresse du site, utilisée par asset/app.js pour les appels AJAX -->
<body class="d-flex flex-column min-vh-100" data-base="<?= e(BASE_URL) ?>">

<nav class="navbar navbar-expand-xl nav-retro sticky-top">
    <div class="container">
        <a class="navbar-brand logo-retro" href="<?= BASE_URL ?>/accueil.php">
            <span class="logo-disque" aria-hidden="true"></span>
            revieweo
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto">
                <?= lienMenu('accueil.php', 'Critiques', 'bi-vinyl', $pageActuelle) ?>
                <?php if (estCritique()): ?>
                    <?= lienMenu('critique_form.php', 'Écrire', 'bi-pencil-square', $pageActuelle) ?>
                    <?= lienMenu('dashboard.php', 'Mon espace', 'bi-speedometer2', $pageActuelle) ?>
                <?php endif; ?>
                <?php if (estAdmin()): ?>
                    <?= lienMenu('admin/dashboard.php', 'Admin', 'bi-shield-lock', $pageActuelle) ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Bouton « Surprends-moi » : ouvre une critique au hasard -->
                <a class="btn btn-retro btn-retro-moutarde btn-sm" href="<?= BASE_URL ?>/surprise.php" title="Ouvrir une critique au hasard">
                    <i class="bi bi-shuffle"></i><span class="ms-1">Surprends-moi</span>
                </a>

                <!-- Bascule mode clair / sombre (géré par asset/app.js) -->
                <button type="button" class="btn btn-theme" id="bascule-theme" aria-label="Changer de thème (clair / sombre)" title="Mode clair / sombre">
                    <i class="bi bi-moon-stars-fill icone-sombre"></i>
                    <i class="bi bi-sun-fill icone-clair"></i>
                </button>

                <?php if (estConnecte()): ?>
                    <span class="pastille-user" title="Connecté">
                        <span class="avatar"><?= e(initiale(pseudoActuel())) ?></span>
                        <!-- le pseudo s'affiche à côté de la pastille sur les grands écrans -->
                        <span class="d-xl-none d-xxl-inline"><?= e(pseudoActuel()) ?></span>
                    </span>
                    <a class="btn btn-outline-retro btn-sm" href="<?= BASE_URL ?>/deconnexion.php">Déconnexion</a>
                <?php else: ?>
                    <a class="btn btn-outline-retro btn-sm" href="<?= BASE_URL ?>/connexion.php">Connexion</a>
                    <a class="btn btn-retro btn-sm" href="<?= BASE_URL ?>/inscription.php">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<!-- Les bandes de couleur 70s sous le menu -->
<div class="rayures-70" aria-hidden="true"></div>

<main class="container my-4 flex-grow-1">
<?php require RACINE . '/vues/partiels/messages.php'; ?>
