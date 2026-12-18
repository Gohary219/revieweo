<?php
/**
 * vues/critique_modifier.php — VUE : page « Modifier une critique »
 * Auteure : Meloïca MPEMBA — Contrôleur : critique_modifier.php
 * Variables reçues : $idCritique, $modeAdmin, $saisie, $erreurs, $genres.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var int $idCritique */
/** @var bool $modeAdmin */
/** @var array $saisie */
/** @var array $erreurs */
/** @var array $genres */
$texteBouton = 'Enregistrer les modifications';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="titre-groovy mb-4"><i class="bi bi-pencil me-2"></i>Modifier
            <?= $modeAdmin ? 'la critique (mode administrateur)' : 'ma critique' ?></h1>

        <?php require RACINE . '/vues/partiels/erreurs.php'; ?>
        <?php require RACINE . '/vues/partiels/formulaire_critique.php'; ?>

        <!-- Formulaire séparé pour supprimer : l'id part en POST vers critique_supprimer.php -->
        <form method="post" action="critique_supprimer.php"
              onsubmit="return confirm('Supprimer définitivement cette critique ?');">
            <input type="hidden" name="id" value="<?= $idCritique ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>Supprimer cette critique
            </button>
        </form>
    </div>
</div>
