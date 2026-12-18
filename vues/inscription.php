<?php
/**
 * vues/inscription.php — VUE : formulaire d'inscription
 * Auteur : Ethan ROUSSEAU-FILIPPINI — Contrôleur : inscription.php
 * Variables reçues : $pseudo et $email (valeurs déjà saisies après une erreur).
 *
 * novalidate : le navigateur laisse passer le formulaire pour que ce soit le serveur
 * qui affiche les erreurs, avec des messages en français identiques pour tout le monde.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var string $pseudo */
/** @var string $email */
?>
<section class="auth-card">
    <h1>Créer un compte</h1>

    <form method="post" action="" novalidate>
        <label for="pseudo">Pseudo (<?= PSEUDO_MIN ?> à <?= PSEUDO_MAX ?> caractères)</label>
        <input type="text" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" required maxlength="<?= PSEUDO_MAX ?>" autocomplete="username">

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="<?= EMAIL_MAX ?>" autocomplete="email">

        <label for="password">Mot de passe (<?= MOT_DE_PASSE_MIN ?> caractères minimum)</label>
        <input type="password" id="password" name="password" required minlength="<?= MOT_DE_PASSE_MIN ?>" autocomplete="new-password">

        <label for="confirm">Confirmer le mot de passe</label>
        <input type="password" id="confirm" name="confirm" required minlength="<?= MOT_DE_PASSE_MIN ?>" autocomplete="new-password">

        <button type="submit">S'inscrire</button>
    </form>

    <p class="alt">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</section>
