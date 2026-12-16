<?php
/**
 * vues/partiels/messages.php — VUE : messages flash en attente
 *
 * Inclus par les deux en-têtes (site et admin) : chaque page affiche donc
 * automatiquement les messages préparés par ajouterFlash() (includes/fonctions.php).
 * Sans JavaScript, ils restent visibles en haut de la page ; avec JavaScript,
 * asset/app.js les transforme en notifications animées (vertes « ok », rouges « err »).
 */
?>
<?php foreach (recupererFlashs() as $flash): ?>
    <p class="<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
<?php endforeach; ?>
