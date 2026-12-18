<?php
/**
 * vues/critique_form.php — VUE : page « Publier une critique »
 * Auteure : Meloïca MPEMBA — Contrôleur : critique_form.php
 * Variables reçues : $saisie, $erreurs, $genres (les champs sont dans vues/partiels/formulaire_critique.php).
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $saisie */
/** @var array $erreurs */
/** @var array $genres */
$texteBouton = 'Publier';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="titre-groovy mb-4"><i class="bi bi-pencil-square me-2"></i>Publier une critique</h1>

        <?php require RACINE . '/vues/partiels/erreurs.php'; ?>
        <?php require RACINE . '/vues/partiels/formulaire_critique.php'; ?>
    </div>
</div>
