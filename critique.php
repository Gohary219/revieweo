<?php

require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/bdd.php";
require_once __DIR__ . "/includes/fonctions.php";
require_once __DIR__ . "/includes/notes.php";

session_start();

const COMMENTAIRE_MAX = 1000; // longueur maximale d'un commentaire

if (empty($_SESSION["id_user"])) { header("Location: connexion.php"); exit; }

// --- Récupération de la critique ---
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: accueil.php");
    exit;
}

$requete = $pdo->prepare(
    "SELECT c.id_critique, c.titre, c.album, c.artiste, c.contenu, c.note,
            c.date_creation, c.epingle, u.pseudo,
            (SELECT COUNT(*) FROM liker l
              WHERE l.id_critique = c.id_critique) AS nb_likes,
            (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR ', ')
               FROM appartenir a
               JOIN categorie cat ON cat.id_categorie = a.id_categorie
              WHERE a.id_critique = c.id_critique) AS categories
       FROM critique c
       JOIN user u ON u.id_user = c.id_user
      WHERE c.id_critique = ?"
);
$requete->execute([$id]);
$critique = $requete->fetch(PDO::FETCH_ASSOC);

if ($critique === false) {
    ajouterFlash("msg err", "Cette critique n'existe pas.");
    header("Location: accueil.php");
    exit;
}

// --- Utilisateur connecté (facultatif) ---
$userId = $_SESSION["id_user"] ?? null;
$pseudoConnecte = null;
if ($userId !== null) {
    $requete = $pdo->prepare("SELECT pseudo FROM user WHERE id_user = ?");
    $requete->execute([$userId]);
    $pseudoConnecte = $requete->fetchColumn() ?: null;
    if ($pseudoConnecte === null) {
        $userId = null;
    }
}

// --- Actions (j'aime / commentaire) : Post/Redirect/Get ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $retour = "Location: critique.php?id=" . $id;

    if ($userId === null) {
        ajouterFlash("msg err", "Vous devez être connecté pour faire cela.");
        header("Location: connexion.php");
        exit;
    }

    $action = $_POST["action"] ?? "";

    if ($action === "like") {
        $requete = $pdo->prepare("SELECT 1 FROM liker WHERE id_user = ? AND id_critique = ?");
        $requete->execute([$userId, $id]);

        if ($requete->fetchColumn()) {
            $requete = $pdo->prepare("DELETE FROM liker WHERE id_user = ? AND id_critique = ?");
        } else {
            $requete = $pdo->prepare("INSERT INTO liker (id_user, id_critique) VALUES (?, ?)");
        }
        $requete->execute([$userId, $id]);

    } elseif ($action === "commenter") {
        $contenu = trim($_POST["contenu"] ?? "");

        if ($contenu === "") {
            ajouterFlash("msg err", "Le commentaire ne peut pas être vide.");
        } elseif (mb_strlen($contenu) > COMMENTAIRE_MAX) {
            ajouterFlash("msg err", "Le commentaire est trop long (" . COMMENTAIRE_MAX . " caractères maximum).");
        } else {
            $requete = $pdo->prepare(
                "INSERT INTO commentaire (contenu, date_creation, id_user, id_critique)
                 VALUES (?, NOW(), ?, ?)"
            );
            $requete->execute([$contenu, $userId, $id]);
            ajouterFlash("msg ok", "Commentaire ajouté.");
        }
        header($retour);
        exit;
    }

    header($retour);
    exit;
}

// --- Données d'affichage ---
$aLike = false;
if ($userId !== null) {
    $requete = $pdo->prepare("SELECT 1 FROM liker WHERE id_user = ? AND id_critique = ?");
    $requete->execute([$userId, $id]);
    $aLike = (bool) $requete->fetchColumn();
}

$requete = $pdo->prepare(
    "SELECT m.contenu, m.date_creation, u.pseudo
       FROM commentaire m
       JOIN user u ON u.id_user = m.id_user
      WHERE m.id_critique = ?
      ORDER BY m.date_creation ASC"
);
$requete->execute([$id]);
$commentaires = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($critique["titre"]) ?> – Revieweo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="liste">
    <div class="container">
        <header class="nav">
            <a class="logo" href="accueil.php">Revieweo</a>
            <div class="nav-user">
                <?php if ($pseudoConnecte !== null): ?>
                    <span><?= e($pseudoConnecte) ?></span>
                    <a href="deconnexion.php">Déconnexion</a>
                <?php else: ?>
                    <a href="connexion.php">Connexion</a>
                    <a href="register.php">Inscription</a>
                <?php endif; ?>
            </div>
        </header>

        <?php foreach (recupererFlashs() as $flash): ?>
            <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
        <?php endforeach; ?>

        <a class="retour" href="accueil.php">← Retour aux critiques</a>

        <main>
            <article class="critique<?= $critique["epingle"] ? " epingle" : "" ?>">
                <div class="critique-tete">
                    <h1><?= e($critique["titre"]) ?></h1>
                    <?= afficherEtoiles((int) $critique["note"]) ?>
                </div>

                <p class="meta"><?= e($critique["artiste"]) ?> – <?= e($critique["album"]) ?></p>

                <div class="contenu"><?= nl2br(e($critique["contenu"])) ?></div>

                <div class="pied">
                    <?php if ($critique["epingle"]): ?><span class="badge">Épinglée</span><?php endif; ?>
                    <span>par <?= e($critique["pseudo"]) ?></span>
                    <span><?= date("d/m/Y", strtotime($critique["date_creation"])) ?></span>
                    <?php if ($critique["categories"]): ?><span><?= e($critique["categories"]) ?></span><?php endif; ?>
                </div>

                <div class="actions">
                    <?php if ($userId !== null): ?>
                        <form method="post" action="critique.php?id=<?= $id ?>">
                            <input type="hidden" name="action" value="like">
                            <button type="submit" class="btn-like<?= $aLike ? " actif" : "" ?>">
                                <?= $aLike ? "Je n'aime plus" : "J'aime" ?> (<?= (int) $critique["nb_likes"] ?>)
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="pied"><?= (int) $critique["nb_likes"] ?> j'aime –
                            <a href="connexion.php">connectez-vous</a> pour aimer cette critique</span>
                    <?php endif; ?>
                </div>
            </article>

            <section class="commentaires" id="commentaires">
                <h2>Commentaires (<?= count($commentaires) ?>)</h2>

                <?php if (!$commentaires): ?>
                    <p class="vide">Aucun commentaire pour le moment.</p>
                <?php endif; ?>

                <?php foreach ($commentaires as $m): ?>
                    <div class="commentaire">
                        <div class="commentaire-meta">
                            <strong><?= e($m["pseudo"]) ?></strong>
                            – <?= date("d/m/Y H:i", strtotime($m["date_creation"])) ?>
                        </div>
                        <p><?= nl2br(e($m["contenu"])) ?></p>
                    </div>
                <?php endforeach; ?>

                <?php if ($userId !== null): ?>
                    <form class="form-commentaire" method="post" action="critique.php?id=<?= $id ?>">
                        <input type="hidden" name="action" value="commenter">

                        <label for="contenu">Ajouter un commentaire</label>
                        <textarea id="contenu" name="contenu" required maxlength="<?= COMMENTAIRE_MAX ?>"></textarea>

                        <button type="submit">Publier</button>
                    </form>
                <?php else: ?>
                    <p class="alt"><a href="connexion.php">Connectez-vous</a> pour laisser un commentaire.</p>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>