<?php

require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/bdd.php";
require_once __DIR__ . "/includes/fonctions.php";

session_start();

if (isset($_SESSION["id_user"])) { header("Location: accueil.php"); exit; }

$erreur = "";
$pseudo = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var(trim($_POST["email"]) ?? "", FILTER_VALIDATE_EMAIL);
    $password = $_POST["password"] ?? "";

    $requete = $pdo->prepare("SELECT id_user, pseudo, email, password FROM user WHERE email = ?");
    $requete->execute([$email]);
    $user = $requete->fetch();


    if ($user !== false && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["id_user"] = $user["id_user"];

        header("Location: accueil.php");
        exit;
    }

    $erreur = "Identifiant ou mot de passe incorrect.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion à Revieweo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="card">
        <h1>Se connecter</h1>

        <?php foreach (recupererFlashs() as $flash): ?>
            <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
        <?php endforeach; ?>

        <?php if ($erreur !== ""): ?>
            <p class="msg err"><?= e($erreur) ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e((string) $email) ?>" required maxlength="250" autocomplete="email">

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            <button type="submit">Se connecter</button>
        </form>

        <p class="alt">Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
    </main>
</body>
</html>