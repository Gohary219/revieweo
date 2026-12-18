<?php
/**
 * vues/connexion.php — VUE : formulaire de connexion
 * Auteur : Ethan ROUSSEAU-FILIPPINI — Contrôleur : connexion.php
 * Variable reçue : $email (valeur déjà saisie).
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var string $email */
?>
<section class="auth-card">
    <h1>Se connecter</h1>

    <form method="post" action="">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="<?= EMAIL_MAX ?>" autocomplete="email">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit">Se connecter</button>
    </form>

    <p class="alt">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</section>
