<?php
/**
 * vues/partiels/erreurs.php — VUE : liste des erreurs d'un formulaire
 * Variable reçue : $erreurs (tableau de messages, éventuellement vide).
 * Les erreurs restent affichées au-dessus du formulaire (et non en notification qui
 * disparaît) : l'utilisateur doit pouvoir les relire pendant qu'il corrige.
 */
?>
<?php foreach ($erreurs as $erreur): ?>
    <div class="alert alert-danger"><?= e($erreur) ?></div>
<?php endforeach; ?>
