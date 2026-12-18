<?php
/**
 * vues/gabarit/pied.php — VUE : bas de toutes les pages publiques
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * Ferme le <main> ouvert par entete.php, affiche le pied de page et charge le JavaScript.
 * La zone #zone-toasts reçoit les notifications : asset/app.js y transforme
 * automatiquement les messages de la page (.msg et [data-toast]) en petites bulles animées.
 */
?>
</main>

<footer class="footer-retro mt-auto">
    <div class="rayures-70" aria-hidden="true"></div>
    <div class="container py-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <a class="logo-retro logo-retro-petit" href="<?= BASE_URL ?>/accueil.php">
            <span class="logo-disque" aria-hidden="true"></span>revieweo
        </a>
        <p class="mb-0 text-center">Le disquaire des critiques d'albums · faites tourner les bons disques ✦</p>
        <small class="text-center text-md-end">&copy; <?= date('Y') ?> – Projet de groupe, UE développement web<br>
            Photos d'artistes : Deezer et Wikimédia Commons (détail dans asset/artistes/sources.txt)</small>
    </div>
</footer>

<!-- Zone où apparaissent les notifications -->
<div class="zone-toasts" id="zone-toasts" aria-live="polite" aria-atomic="false"></div>

<!-- Bootstrap (menu mobile) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Interactions du site : filtres, tri, likes, étoiles, thème, notifications, animations -->
<script src="<?= BASE_URL ?>/asset/app.js"></script>
</body>
</html>
