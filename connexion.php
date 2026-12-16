<?php
/**
 * connexion.php — Connexion d'un utilisateur
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * Fonctionnement :
 *  1. L'utilisateur saisit son email et son mot de passe.
 *  2. On cherche l'email dans la table user.
 *  3. password_verify() compare le mot de passe saisi avec le hash enregistré.
 *  4. Si c'est bon : on enregistre l'utilisateur dans la session et on va à l'accueil.
 *     Sinon : message d'erreur volontairement vague (on ne dit pas si c'est l'email
 *     ou le mot de passe qui est faux, pour ne pas aider quelqu'un qui devine des comptes).
 *
 * [Intégration] Modifications du chef de projet :
 *  - includes/auth.php remplace config.php + bdd.php + session_start() (il fait les trois) ;
 *  - la session est remplie par connecterUtilisateur(), au format commun à toute l'équipe
 *    (id, pseudo et rôle), pour que les pages critique et admin reconnaissent l'utilisateur ;
 *  - un compte banni (rôle 0) ne peut plus se connecter ;
 *  - le header et le footer communs remplacent l'en-tête HTML de la page ;
 *  - lien corrigé : register.php n'existe pas, la page s'appelle inscription.php.
 *  - thème rétro : carte avec un petit vinyle qui tourne, erreurs affichées en notification.
 */

require_once __DIR__ . "/includes/auth.php";      // session + connexion BDD ($pdo)
require_once __DIR__ . "/includes/fonctions.php"; // e(), messages flash

// Déjà connecté ? Inutile de rester ici.
if (estConnecte()) { header("Location: accueil.php"); exit; }

$erreur = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // [Intégration] trim() est appliqué après le "?? ''" : sinon PHP affiche un avertissement
    // quand le champ est absent.
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // [Intégration] on récupère aussi le rôle, nécessaire à la session commune
    $requete = $pdo->prepare("SELECT id_user, pseudo, email, password, role FROM user WHERE email = ?");
    $requete->execute([$email]);
    $user = $requete->fetch();

    if ($user !== false && password_verify($password, $user["password"])) {

        if ((int) $user["role"] === ROLE_BANNI) {
            $erreur = "Ce compte a été suspendu par un administrateur.";
        } else {
            // Enregistre id, pseudo et rôle dans la session (et régénère l'id de session)
            connecterUtilisateur($user);
            ajouterFlash("msg ok", "Bienvenue " . $user["pseudo"] . " !");
            header("Location: accueil.php");
            exit;
        }
    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}

$titrePage = "Connexion";
require_once __DIR__ . "/includes/header.php";
?>

<section class="auth-card">
    <h1>Se connecter</h1>

    <?php foreach (recupererFlashs() as $flash): ?>
        <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
    <?php endforeach; ?>

    <?php if ($erreur !== ""): ?>
        <p class="msg err"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="250" autocomplete="email">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit">Se connecter</button>
    </form>

    <p class="alt">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
