<?php
/**
 * inscription.php — Création d'un compte
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * Fonctionnement :
 *  1. Le visiteur choisit un pseudo, un email et un mot de passe (saisi deux fois).
 *  2. Toute la validation est faite côté serveur en PHP (longueurs, email valide,
 *     mots de passe identiques, pseudo et email pas déjà utilisés).
 *  3. Le mot de passe est haché avec password_hash() : il n'est jamais stocké en clair.
 *  4. Le compte est créé avec le rôle 1 (utilisateur). Seul un admin peut le promouvoir.
 *  5. Post/Redirect/Get : après l'envoi on redirige toujours, pour qu'un rechargement
 *     de la page ne renvoie pas le formulaire une deuxième fois.
 *
 * [Intégration] Modifications du chef de projet :
 *  - includes/auth.php remplace config.php + bdd.php + session_start() ;
 *  - le rôle utilise la constante ROLE_UTILISATEUR (= 1) au lieu du chiffre en dur ;
 *  - le header et le footer communs remplacent l'en-tête HTML de la page ;
 *  - la limite HTML du pseudo (maxlength) est alignée sur la vérification PHP (50).
 *  - thème rétro : carte avec un petit vinyle qui tourne, messages affichés en notification.
 */
declare(strict_types=1);

require_once __DIR__ . "/includes/auth.php";      // session + connexion BDD ($pdo)
require_once __DIR__ . "/includes/fonctions.php"; // e(), messages flash

// Déjà connecté ? Inutile de créer un compte.
if (estConnecte()) { header("Location: accueil.php"); exit; }

// Valeurs saisies lors de l'essai précédent (pour ne pas tout retaper en cas d'erreur)
$old = $_SESSION["old"] ?? [];
unset($_SESSION["old"]);
$errors = [];
$success = false;
$pseudo = $old["pseudo"] ?? "";
$email = $old["email"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pseudo = trim($_POST["pseudo"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    // --- Validation des champs ---
    if ($pseudo === "" || mb_strlen($pseudo) < 2 || mb_strlen($pseudo) > 50) {
        $errors["pseudo"] = "Le pseudo doit contenir entre 2 et 50 caractères.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 250) {
        $errors["email"] = "L'adresse mail est invalide.";
    }

    if (strlen($password) < 8) {
        $errors["password"] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($password !== $confirm) {
        $errors["confirm"] = "Les mots de passe ne correspondent pas.";
    }

    if (!$errors) {
        try {
            // --- Unicité de l'email et du pseudo (règle de gestion) ---
            $requete = $pdo->prepare("SELECT id_user FROM user WHERE email = ?");
            $requete->execute([$email]);
            if ($requete->fetch()) {
                $errors["email"] = "Cette adresse mail est déjà utilisée.";
            }

            $requete = $pdo->prepare("SELECT id_user FROM user WHERE pseudo = ?");
            $requete->execute([$pseudo]);
            if ($requete->fetch()) {
                $errors["pseudo"] = "Le pseudo est déjà pris.";
            }

            // --- Création du compte ---
            if (!$errors) {
                $stmt = $pdo->prepare(
                    'INSERT INTO `user` (pseudo, email, password, role)
                     VALUES (:pseudo, :email, :password, :role)'
                );
                $stmt->execute([
                    'pseudo'   => $pseudo,
                    'email'    => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT), // jamais en clair
                    'role'     => ROLE_UTILISATEUR,
                ]);
                $success = true;
                $pseudo = $email = "";
            }

        } catch (PDOException $ex) {
            error_log($ex->getMessage()); // détail technique dans les logs, pas à l'écran
            $errors["log"] = "Une erreur est survenue, veuillez réessayer plus tard.";
        }
    }
}

// --- Post/Redirect/Get ---
if ($success) {
    ajouterFlash("msg ok", "Inscription réussie ! Vous pouvez maintenant vous connecter.");
    header("Location: connexion.php");
    exit;
}

if ($errors) {
    foreach ($errors as $err) {
        ajouterFlash("msg err", $err);
    }
    $_SESSION["old"] = ["pseudo" => $pseudo, "email" => $email];
    header("Location: inscription.php");
    exit;
}

$titrePage = "Inscription";
require_once __DIR__ . "/includes/header.php";
?>

<section class="auth-card">
    <h1>Créer un compte</h1>

    <?php foreach (recupererFlashs() as $flash): ?>
        <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
    <?php endforeach; ?>

    <form method="post" action="" novalidate>

        <label for="pseudo">Pseudo (2 à 50 caractères)</label>
        <input type="text" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" required maxlength="50" autocomplete="username">

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="250" autocomplete="email">

        <label for="password">Mot de passe (8 caractères minimum)</label>
        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">

        <label for="confirm">Confirmer le mot de passe</label>
        <input type="password" id="confirm" name="confirm" required minlength="8" autocomplete="new-password">

        <button type="submit">S'inscrire</button>
    </form>

    <p class="alt">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
