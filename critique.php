<?php
/**
 * critique.php — Page de détail d'une critique (utilisation : critique.php?id=12)
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * Affiche le texte complet d'une critique, sa note, son auteur, ses genres,
 * puis les commentaires du plus ancien au plus récent.
 * Un membre connecté peut :
 *   - aimer la critique ou retirer son « j'aime » ;
 *   - publier un commentaire.
 * Après chaque action, la page se redirige vers elle-même (Post/Redirect/Get) :
 * si on actualise le navigateur, l'action n'est pas envoyée une deuxième fois.
 *
 * [Intégration] Modifications du chef de projet :
 *  - includes/auth.php remplace config.php + bdd.php + session_start() ;
 *  - la page est lisible SANS connexion (cahier des charges 5.1 : un visiteur peut lire
 *    une critique complète). Il faut toujours être connecté pour liker ou commenter ;
 *  - l'utilisateur connecté vient de userId() (session commune) ;
 *  - ajout des boutons Modifier / Supprimer, visibles pour l'auteur et pour l'admin ;
 *  - le header et le footer communs remplacent l'en-tête HTML de la page.
 *  - thème « rétro vinyle 70s » : grande pochette avec vinyle qui tourne, lettrine,
 *    commentaires en bulles, like en AJAX avec animation (le formulaire reste en secours).
 */

require_once __DIR__ . "/includes/auth.php";      // session + connexion BDD ($pdo)
require_once __DIR__ . "/includes/fonctions.php"; // e(), messages flash
require_once __DIR__ . "/includes/notes.php";     // afficherEtoiles()
require_once __DIR__ . "/includes/design.php";    // pochette(), mentionNote(), initiale()

const COMMENTAIRE_MAX = 1000; // longueur maximale d'un commentaire

// --- Récupération de la critique ---
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: accueil.php");
    exit;
}

$requete = $pdo->prepare(
    "SELECT c.id_critique, c.titre, c.album, c.artiste, c.contenu, c.note,
            c.date_creation, c.epingle, c.id_user, u.pseudo,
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
// [Intégration] userId() renvoie 0 pour un visiteur : on garde null comme dans le code d'origine.
$userId = estConnecte() ? userId() : null;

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
        // Déjà liké ? On retire le like. Sinon on l'ajoute. (un seul like par personne)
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

$titrePage = $critique["titre"];
require_once __DIR__ . "/includes/header.php";
?>

<?php foreach (recupererFlashs() as $flash): ?>
    <!-- Transformé en notification par asset/app.js -->
    <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
<?php endforeach; ?>

<a class="retour" href="accueil.php"><i class="bi bi-arrow-left"></i> Retour aux critiques</a>

<article class="critique detail-critique<?= $critique["epingle"] ? " epingle" : "" ?>">
    <?php if ($critique["epingle"]): ?><span class="badge-epingle">📌 Coup de cœur</span><?php endif; ?>

    <!-- [Intégration] Grande pochette générée, le vinyle sorti tourne (includes/design.php) -->
    <?= pochette($critique["album"], $critique["artiste"], "lg") ?>

    <div>
        <div class="critique-tete">
            <h1><?= e($critique["titre"]) ?></h1>
        </div>

        <p class="meta fs-5"><?= e($critique["artiste"]) ?> – <em><?= e($critique["album"]) ?></em></p>

        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
            <?= afficherEtoiles((int) $critique["note"]) ?>
            <span class="mention mention-<?= (int) $critique["note"] ?>"><?= e(mentionNote((int) $critique["note"])) ?></span>
        </div>

        <div class="pied">
            <span class="auteur"><span class="avatar"><?= e(initiale($critique["pseudo"])) ?></span><?= e($critique["pseudo"]) ?></span>
            <span><i class="bi bi-calendar3"></i> <?= date("d/m/Y", strtotime($critique["date_creation"])) ?></span>
            <?php if ($critique["categories"]): ?>
                <?php foreach (explode(", ", $critique["categories"]) as $genre): ?>
                    <span class="genre-etiquette"><?= e($genre) ?></span>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="contenu"><?= nl2br(e($critique["contenu"])) ?></div>

        <div class="actions">
            <?php if ($userId !== null): ?>
                <!-- Formulaire classique (marche sans JavaScript). Avec JavaScript, app.js
                     intercepte le clic (data-id) et passe par AJAX avec l'explosion de cœurs. -->
                <form method="post" action="critique.php?id=<?= $id ?>">
                    <input type="hidden" name="action" value="like">
                    <button type="submit" class="btn-like<?= $aLike ? " liked" : "" ?>" data-id="<?= $id ?>">
                        <span class="coeur">❤</span>
                        <span class="like-libelle"><?= $aLike ? "Je n'aime plus" : "J'aime" ?></span>
                        (<span class="like-count"><?= (int) $critique["nb_likes"] ?></span>)
                    </button>
                </form>
            <?php else: ?>
                <span class="text-muted"><span class="coeur">❤</span> <?= (int) $critique["nb_likes"] ?> j'aime –
                    <a href="connexion.php">connectez-vous</a> pour aimer cette critique</span>
            <?php endif; ?>

            <?php // [Intégration] Gestion de la critique : réservée à son auteur et à l'admin ?>
            <?php if (peutGererCritique((int) $critique["id_user"])): ?>
                <a class="btn btn-outline-retro btn-sm" href="critique_modifier.php?id=<?= $id ?>"><i class="bi bi-pencil me-1"></i>Modifier</a>
                <form method="post" action="critique_supprimer.php"
                      onsubmit="return confirm('Supprimer définitivement cette critique ?');">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-trash me-1"></i>Supprimer</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</article>

<section class="commentaires" id="commentaires">
    <h2><i class="bi bi-chat-quote me-2"></i>Commentaires (<?= count($commentaires) ?>)</h2>

    <?php if (!$commentaires): ?>
        <p class="vide text-start">Aucun commentaire pour le moment. Lance la discussion !</p>
    <?php endif; ?>

    <?php foreach ($commentaires as $m): ?>
        <!-- [Intégration] commentaire en bulle de discussion avec la pastille de l'auteur -->
        <div class="commentaire apparition">
            <span class="avatar"><?= e(initiale($m["pseudo"])) ?></span>
            <div class="commentaire-bulle">
                <div class="commentaire-meta">
                    <strong><?= e($m["pseudo"]) ?></strong>
                    – <?= date("d/m/Y H:i", strtotime($m["date_creation"])) ?>
                </div>
                <p><?= nl2br(e($m["contenu"])) ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if ($userId !== null): ?>
        <form class="form-commentaire" method="post" action="critique.php?id=<?= $id ?>">
            <input type="hidden" name="action" value="commenter">

            <label for="contenu">Ajouter un commentaire</label>
            <textarea id="contenu" name="contenu" required maxlength="<?= COMMENTAIRE_MAX ?>"
                      placeholder="Qu'en as-tu pensé ?"></textarea>

            <button type="submit"><i class="bi bi-send me-1"></i>Publier</button>
        </form>
    <?php else: ?>
        <p class="alt text-start"><a href="connexion.php">Connectez-vous</a> pour laisser un commentaire.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
