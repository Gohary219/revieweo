<?php
/**
 * accueil.php — Page d'accueil : liste de toutes les critiques
 * Auteurs : Ethan ROUSSEAU-FILIPPINI (liste, requête SQL, filtre par catégorie)
 *           David MOUPAYA LAFOUMOU (barre de filtres JavaScript, likes en AJAX)
 *
 * Fonctionnement :
 *  - Une seule requête SQL récupère toutes les critiques avec, pour chacune, le nombre
 *    de likes, le nombre de commentaires et ses genres (sous-requêtes). C'est plus
 *    efficace que de lancer une requête par critique.
 *  - Les critiques épinglées par l'admin s'affichent en premier, puis les plus récentes.
 *  - Deux façons de filtrer :
 *      1. les boutons de catégorie en haut (filtre côté serveur, ?categorie=ID dans l'URL) ;
 *      2. la barre de recherche / genre / note / tri (filtre instantané en JavaScript,
 *         sans recharger la page : voir asset/app.js). Le JS lit les attributs data-*
 *         placés sur chaque carte.
 *  - Bouton ❤ : like / unlike en AJAX (asset/app.js -> api/like_critique.php).
 *
 * [Intégration] Modifications du chef de projet :
 *  - includes/auth.php remplace config.php + bdd.php + session_start() ;
 *  - la page est visible SANS connexion (cahier des charges 5.1 : un visiteur peut voir
 *    la liste des critiques). L'ancienne redirection vers connexion.php a été retirée ;
 *  - le header et le footer communs remplacent l'en-tête HTML (le pseudo et les liens
 *    Connexion / Inscription / Déconnexion sont maintenant dans includes/header.php) ;
 *  - ajout de la barre de filtres et du bouton like de David (repris de son asset/index.php) ;
 *  - thème « rétro vinyle 70s » : bannière avec platine animée, cartes en grille avec une
 *    pochette générée pour chaque album (fonction pochette() de includes/design.php).
 */

require_once __DIR__ . "/includes/auth.php";      // session + connexion BDD ($pdo)
require_once __DIR__ . "/includes/fonctions.php"; // e(), messages flash
require_once __DIR__ . "/includes/notes.php";     // afficherEtoiles()
require_once __DIR__ . "/includes/design.php";    // pochette(), mentionNote(), initiale()

// --- Catégories (pour les boutons de filtre et la liste déroulante) ---
$categories = $pdo->query("SELECT id_categorie, nom FROM categorie ORDER BY nom")
                  ->fetchAll(PDO::FETCH_ASSOC);
$categorieActive = filter_input(INPUT_GET, "categorie", FILTER_VALIDATE_INT) ?: null;

// --- Liste des critiques (épinglées d'abord, puis les plus récentes) ---
// a_like : 1 si l'utilisateur connecté a déjà liké la critique (pour colorer le bouton ❤)
$sql = "SELECT c.id_critique, c.titre, c.album, c.artiste, c.contenu, c.note,
               c.date_creation, c.epingle, u.pseudo,
               (SELECT COUNT(*) FROM liker l
                 WHERE l.id_critique = c.id_critique) AS nb_likes,
               (SELECT COUNT(*) FROM liker l
                 WHERE l.id_critique = c.id_critique AND l.id_user = ?) AS a_like,
               (SELECT COUNT(*) FROM commentaire m
                 WHERE m.id_critique = c.id_critique) AS nb_commentaires,
               (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR ', ')
                  FROM appartenir a
                  JOIN categorie cat ON cat.id_categorie = a.id_categorie
                 WHERE a.id_critique = c.id_critique) AS categories
          FROM critique c
          JOIN user u ON u.id_user = c.id_user";
$params = [userId()]; // 0 pour un visiteur : aucun like trouvé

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

// [Intégration] Quelques chiffres pour la bannière d'accueil
$stats = $pdo->query(
    "SELECT (SELECT COUNT(*) FROM critique) AS critiques,
            (SELECT COUNT(*) FROM user)     AS membres,
            (SELECT COUNT(*) FROM liker)    AS likes"
)->fetch();

$titrePage = "Critiques";
require_once __DIR__ . "/includes/header.php";
?>

<!-- ===== Bannière d'accueil ===== -->
<section class="hero-banner">
    <div class="hero-texte">
        <span class="hero-surtitre">✦ Le disquaire des critiques</span>
        <h1 class="hero-titre">Pose le diamant,<br>lis la critique.</h1>
        <p class="hero-sous-titre">
            Albums cultes, pépites oubliées, sorties du moment : notez, débattez et
            découvrez la musique avec la communauté Revieweo.
        </p>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="surprise.php" class="btn btn-retro btn-lg"><i class="bi bi-shuffle me-2"></i>Surprends-moi</a>
            <?php if (estCritique()): ?>
                <a href="critique_form.php" class="btn btn-outline-retro btn-lg"><i class="bi bi-pencil-square me-2"></i>Écrire une critique</a>
            <?php elseif (!estConnecte()): ?>
                <a href="inscription.php" class="btn btn-outline-retro btn-lg">Rejoindre le club</a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div><strong data-compter="<?= (int) $stats["critiques"] ?>"><?= (int) $stats["critiques"] ?></strong><span>critiques</span></div>
            <div><strong data-compter="<?= (int) $stats["membres"] ?>"><?= (int) $stats["membres"] ?></strong><span>mélomanes</span></div>
            <div><strong data-compter="<?= (int) $stats["likes"] ?>"><?= (int) $stats["likes"] ?></strong><span>coups de cœur</span></div>
        </div>
    </div>

    <!-- Platine dessinée en CSS : disque qui tourne, bras de lecture, égaliseur -->
    <div class="platine" aria-hidden="true">
        <div class="platine-disque"></div>
        <div class="platine-bras"></div>
        <div class="egaliseur"><span></span><span></span><span></span><span></span></div>
    </div>
</section>

<?php foreach (recupererFlashs() as $flash): ?>
    <!-- Transformé en notification par asset/app.js -->
    <p class="<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
<?php endforeach; ?>

<!-- ===== 1. Filtre par catégorie (côté serveur : recharge la page avec ?categorie=ID) ===== -->
<nav class="filtres" aria-label="Catégories">
    <a href="accueil.php" class="chip<?= $categorieActive === null ? " actif" : "" ?>">Toutes</a>
    <?php foreach ($categories as $cat): ?>
        <a href="accueil.php?categorie=<?= (int) $cat["id_categorie"] ?>"
           class="chip<?= $categorieActive === (int) $cat["id_categorie"] ? " actif" : "" ?>">
            <?= e($cat["nom"]) ?>
        </a>
    <?php endforeach; ?>
</nav>

<!-- ===== 2. Barre de filtres dynamique (David) : filtrage instantané par asset/app.js ===== -->
<div class="panneau-filtres row g-3 mx-0">
    <div class="col-md-4">
        <label for="filtre-recherche" class="form-label mb-1">Rechercher <small class="text-muted">(touche « / »)</small></label>
        <input type="text" id="filtre-recherche" class="form-control"
               placeholder="Titre, album ou artiste...">
    </div>
    <div class="col-md-3">
        <label for="filtre-genre" class="form-label mb-1">Genre musical</label>
        <select id="filtre-genre" class="form-select">
            <option value="">Tous les genres</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e(mb_strtolower($cat["nom"])) ?>"><?= e($cat["nom"]) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label for="filtre-note" class="form-label mb-1">Note minimale</label>
        <select id="filtre-note" class="form-select">
            <option value="0">Toutes</option>
            <option value="3">3★ et plus</option>
            <option value="4">4★ et plus</option>
            <option value="5">5★ uniquement</option>
        </select>
    </div>
    <div class="col-md-3">
        <!-- [Intégration] Tri par note ou par date : demandé par le cahier des charges (5.2) -->
        <label for="tri" class="form-label mb-1">Trier par</label>
        <select id="tri" class="form-select">
            <option value="defaut">Coups de cœur puis récentes</option>
            <option value="date-desc">Date (récentes d'abord)</option>
            <option value="date-asc">Date (anciennes d'abord)</option>
            <option value="note-desc">Note (meilleures d'abord)</option>
            <option value="note-asc">Note (moins bonnes d'abord)</option>
        </select>
    </div>
</div>

<p class="compteur-resultats" id="compteur-resultats" aria-live="polite">
    <?= count($critiques) ?> critique<?= count($critiques) > 1 ? "s" : "" ?>
</p>

<!-- ===== 3. Liste des critiques (grille de cartes) ===== -->
<div id="liste-critiques" class="grille-critiques">
    <?php foreach ($critiques as $index => $c): ?>
        <!-- Les attributs data-* transmettent les valeurs au JavaScript pour filtrer et trier -->
        <article class="critique critique-item apparition<?= $c["epingle"] ? " epingle" : "" ?>"
                 data-titre="<?= e($c["titre"] . " " . $c["album"]) ?>"
                 data-artiste="<?= e($c["artiste"]) ?>"
                 data-genres="<?= e((string) $c["categories"]) ?>"
                 data-note="<?= (int) $c["note"] ?>"
                 data-date="<?= e($c["date_creation"]) ?>"
                 data-ordre="<?= $index ?>">

            <?php if ($c["epingle"]): ?><span class="badge-epingle">📌 Coup de cœur</span><?php endif; ?>

            <!-- Pochette générée + vinyle qui sort au survol -->
            <?= pochette($c["album"], $c["artiste"]) ?>

            <div class="critique-tete">
                <h2>
                    <!-- Ce lien couvre toute la carte (voir .critique h2 a::after dans le CSS) -->
                    <a href="critique.php?id=<?= (int) $c["id_critique"] ?>"><?= e($c["titre"]) ?></a>
                </h2>
            </div>

            <p class="meta"><?= e($c["artiste"]) ?> – <em><?= e($c["album"]) ?></em></p>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?= afficherEtoiles((int) $c["note"]) ?>
                <span class="mention mention-<?= (int) $c["note"] ?>"><?= e(mentionNote((int) $c["note"])) ?></span>
            </div>

            <p class="extrait"><?= e(mb_strimwidth($c["contenu"], 0, 160, "…")) ?></p>

            <?php if ($c["categories"]): ?>
                <div class="genres-carte">
                    <?php foreach (explode(", ", $c["categories"]) as $genre): ?>
                        <span class="genre-etiquette"><?= e($genre) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="pied">
                <span class="auteur"><span class="avatar"><?= e(initiale($c["pseudo"])) ?></span><?= e($c["pseudo"]) ?></span>
                <span><?= date("d/m/Y", strtotime($c["date_creation"])) ?></span>
                <span title="Commentaires"><i class="bi bi-chat-dots"></i> <?= (int) $c["nb_commentaires"] ?></span>

                <!-- Bouton like en AJAX (David). Pour un visiteur, le serveur répond
                     "Connectez-vous pour liker" (règle de gestion : il faut être connecté). -->
                <button type="button"
                        class="btn-like ms-auto<?= $c["a_like"] ? " liked" : "" ?>"
                        data-id="<?= (int) $c["id_critique"] ?>"
                        aria-label="J'aime cette critique"
                        title="<?= estConnecte() ? "J'aime / Je n'aime plus" : "Connectez-vous pour aimer cette critique" ?>">
                    <span class="coeur">❤</span> <span class="like-count"><?= (int) $c["nb_likes"] ?></span>
                </button>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if (!$critiques): ?>
    <p class="vide">Aucune critique pour le moment… le disque est encore vierge.</p>
<?php endif; ?>

<!-- Affiché par JavaScript quand aucun résultat ne correspond aux filtres -->
<p id="aucun-resultat" class="vide" style="display: none;">Aucune critique ne correspond à ces critères. Essaie un autre genre !</p>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
