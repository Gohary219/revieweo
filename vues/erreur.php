<?php
/**
 * vues/erreur.php — VUE : page d'erreur (accès refusé, page introuvable…)
 * Affichée par afficherErreur() (includes/controleur.php).
 * Variable reçue : $message.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var string $message */
?>
<section class="auth-card text-center">
    <h1>Oups…</h1>
    <p><?= e($message) ?></p>
    <a class="btn btn-retro" href="<?= BASE_URL ?>/accueil.php"><i class="bi bi-arrow-left me-1"></i>Retour à l'accueil</a>
</section>
