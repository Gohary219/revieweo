<?php
/**
 * vues/gabarit/pied_admin.php — VUE : bas des pages de l'espace administrateur
 * Auteur : David MOUPAYA LAFOUMOU (fin de page commune de ses pages admin)
 *
 * Ferme le conteneur ouvert par entete_admin.php et charge le JavaScript.
 * La zone #zone-toasts reçoit les notifications créées par asset/app.js.
 */
?>
</div>

<div class="zone-toasts" id="zone-toasts" aria-live="polite"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/asset/app.js"></script>
</body>
</html>
