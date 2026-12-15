<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/bdd.php";
require_once __DIR__ . "/includes/fonctions.php";

session_start();

if (isset($_SESSION["id_user"])) { header("Location: accueil.php"); exit; };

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

        try{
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

            if (!$errors) {
                $stmt = $pdo->prepare(
                    'INSERT INTO `user` (pseudo, email, password, role)
                     VALUES (:pseudo, :email, :password, :role)'
                );
                $stmt->execute([
                    'pseudo'   => $pseudo,
                    'email'    => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role'     => 1
                ]);
                $success = true;
                $pseudo = $email = "";
            } 

        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errors["log"] = "Une erreur est survenue, veuillez réassayer plus tard.";
        }
    }
}

if ($success) {
    ajouterFlash("msg ok", "Inscription réussie ! Vous pouvez maintenant vous connecter");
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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription à Revieweo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="card">
        <h1>Créer un compte</h1>

        <?php foreach (recupererFlashs() as $flash): ?>
            <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
        <?php endforeach; ?>

        <form method="post" action="" novalidate>

            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" required maxlength="100" autocomplete="username">

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="250" autocomplete="email">

            <label for="password">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">

            <label for="confirm">Confirmer le mot de passe</label>
            <input type="password" id="confirm" name="confirm" required minlength="8" autocomplete="new-password">

            <button type="submit">S'inscrire</button>
        </form>
    </main>
</body>
</html>