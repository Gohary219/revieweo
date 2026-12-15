<?php

require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/bdd.php";
require_once __DIR__ . "/includes/fonctions.php";
require_once __DIR__ . "/includes/notes.php";

session_start();

if (!isset($_SESSION["id_user"])) { header("Location: connexion.php"); exit; };
// Utilisateur connecté (la page reste visible sans connexion)
$pseudoConnecte = null;
if (isset($_SESSION["id_user"])) {
    $requete = $pdo->prepare("SELECT pseudo FROM user WHERE id_user = ?");
    $requete->execute([$_SESSION["id_user"]]);
    $pseudoConnecte = $requete->fetchColumn() ?: null;
}

// Catégories pour le filtre
$categories = $pdo->query("SELECT id_categorie, nom FROM categorie ORDER BY nom")
                  ->fetchAll(PDO::FETCH_ASSOC);
$categorieActive = filter_input(INPUT_GET, "categorie", FILTER_VALIDATE_INT) ?: null;

// Liste des critiques (épinglées d'abord, puis les plus récentes)
$sql = "SELECT c.id_critique, c.titre, c.album, c.artiste, c.contenu, c.note,
               c.date_creation, c.epingle, u.pseudo,
               (SELECT COUNT(*) FROM liker l
                 WHERE l.id_critique = c.id_critique) AS nb_likes,
               (SELECT COUNT(*) FROM commentaire m
                 WHERE m.id_critique = c.id_critique) AS nb_commentaires,
               (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR ', ')
                  FROM appartenir a
                  JOIN categorie cat ON cat.id_categorie = a.id_categorie
                 WHERE a.id_critique = c.id_critique) AS categories
          FROM critique c
          JOIN user u ON u.id_user = c.id_user";
$params = [];

if ($categorieActive !== null) {
    $sql .= " WHERE EXISTS (SELECT 1 FROM appartenir a
                             WHERE a.id_critique = c.id_critique
                               AND a.id_categorie = ?)";
    $params[] = $categorieActive;
}

$sql .= " ORDER BY c.epingle DESC, c.date_creation DESC";

$requete = $pdo->prepare($sql);
$requete->execute($params);
$critiques = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Revieweo – Critiques</title>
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

        <nav class="filtres" aria-label="Catégories">
            <a href="accueil.php" class="chip<?= $categorieActive === null ? " actif" : "" ?>">Toutes</a>
            <?php foreach ($categories as $cat): ?>
                <a href="accueil.php?categorie=<?= (int) $cat["id_categorie"] ?>"
                   class="chip<?= $categorieActive === (int) $cat["id_categorie"] ? " actif" : "" ?>">
                    <?= e($cat["nom"]) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <main>
            <?php if (!$critiques): ?>
                <p class="vide">Aucune critique pour le moment.</p>
            <?php endif; ?>

            <?php foreach ($critiques as $c): ?>
                <article class="critique<?= $c["epingle"] ? " epingle" : "" ?>">
                    <div class="critique-tete">
                        <h2>
                            <a href="critique.php?id=<?= (int) $c["id_critique"] ?>"><?= e($c["titre"]) ?></a>
                        </h2>
                        <?= afficherEtoiles((int) $c["note"]) ?>
                    </div>

                    <p class="meta"><?= e($c["artiste"]) ?> – <?= e($c["album"]) ?></p>
                    <p class="extrait"><?= e(mb_strimwidth($c["contenu"], 0, 220, "…")) ?></p>

                    <div class="pied">
                        <?php if ($c["epingle"]): ?><span class="badge">Épinglée</span><?php endif; ?>
                        <span>par <?= e($c["pseudo"]) ?></span>
                        <span><?= date("d/m/Y", strtotime($c["date_creation"])) ?></span>
                        <span><?= (int) $c["nb_likes"] ?> j'aime</span>
                        <span><?= (int) $c["nb_commentaires"] ?> commentaire<?= $c["nb_commentaires"] > 1 ? "s" : "" ?></span>
                        <?php if ($c["categories"]): ?><span><?= e($c["categories"]) ?></span><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </main>
    </div>
</body>
</html>