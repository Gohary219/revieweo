<?php
/**
 * vues/accueil.php — VUE : page d'accueil (bannière, filtres, grille des critiques)
 * Auteurs : Ethan ROUSSEAU-FILIPPINI (liste) et David MOUPAYA LAFOUMOU (filtres JS, likes)
 * Contrôleur : accueil.php
 *
 * Variables reçues :
 *   $critiques       liste des critiques (voir listerCritiques())
 *   $categories      tous les genres
 *   $categorieActive id du genre choisi par les boutons du haut, ou null
 *   $stats           ['critiques' => …, 'membres' => …, 'likes' => …]
 *
 * Chaque carte porte des attributs data-* (titre, artiste, genres, note, date, ordre) :
 * c'est là que asset/app.js lit les valeurs pour filtrer et trier sans recharger la page.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $critiques */
/** @var array $categories */
/** @var ?int $categorieActive */
/** @var array $stats */
?>
<!-- ===== Bannière : texte d'accueil, chiffres animés et platine dessinée en CSS ===== -->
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
        <!-- data-compter : asset/app.js fait défiler le nombre de 0 jusqu'à sa valeur -->
        <div class="hero-stats">
            <div><strong data-compter="<?= $stats['critiques'] ?>"><?= $stats['critiques'] ?></strong><span>critiques</span></div>
            <div><strong data-compter="<?= $stats['membres'] ?>"><?= $stats['membres'] ?></strong><span>mélomanes</span></div>
            <div><strong data-compter="<?= $stats['likes'] ?>"><?= $stats['likes'] ?></strong><span>coups de cœur</span></div>
        </div>
    </div>

    <div class="platine" aria-hidden="true">
        <div class="platine-disque"></div>
        <div class="platine-bras"></div>
        <div class="egaliseur"><span></span><span></span><span></span><span></span></div>
    </div>
</section>

<!-- ===== 1. Filtre par genre côté serveur (recharge la page avec ?categorie=ID) ===== -->
<nav class="filtres" aria-label="Catégories">
    <a href="accueil.php" class="chip<?= $categorieActive === null ? ' actif' : '' ?>">Toutes</a>
    <?php foreach ($categories as $cat): ?>
        <a href="accueil.php?categorie=<?= (int) $cat['id_categorie'] ?>"
           class="chip<?= $categorieActive === (int) $cat['id_categorie'] ? ' actif' : '' ?>">
            <?= e($cat['nom']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<!-- ===== 2. Filtres instantanés en JavaScript (David) ===== -->
<div class="panneau-filtres row g-3 mx-0">
    <div class="col-md-4">
        <label for="filtre-recherche" class="form-label mb-1">Rechercher <small class="text-muted">(touche « / »)</small></label>
        <input type="text" id="filtre-recherche" class="form-control" placeholder="Titre, album ou artiste...">
    </div>
    <div class="col-md-3">
        <label for="filtre-genre" class="form-label mb-1">Genre musical</label>
        <select id="filtre-genre" class="form-select">
            <option value="">Tous les genres</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e(mb_strtolower($cat['nom'])) ?>"><?= e($cat['nom']) ?></option>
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
        <!-- Tri par note ou par date : demandé par le cahier des charges (5.2) -->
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
    <?= count($critiques) ?> critique<?= count($critiques) > 1 ? 's' : '' ?>
</p>

<!-- ===== 3. Grille des critiques ===== -->
<div id="liste-critiques" class="grille-critiques">
    <?php foreach ($critiques as $index => $c): ?>
        <article class="critique critique-item apparition<?= $c['epingle'] ? ' epingle' : '' ?>"
                 data-titre="<?= e($c['titre'] . ' ' . $c['album']) ?>"
                 data-artiste="<?= e($c['artiste']) ?>"
                 data-genres="<?= e((string) $c['categories']) ?>"
                 data-note="<?= (int) $c['note'] ?>"
                 data-date="<?= e($c['date_creation']) ?>"
                 data-ordre="<?= $index ?>">

            <?php if ($c['epingle']): ?><span class="badge-epingle">📌 Coup de cœur</span><?php endif; ?>

            <?= pochette($c['album'], $c['artiste']) ?>

            <div class="critique-tete">
                <h2>
                    <!-- Ce lien couvre toute la carte (règle .critique h2 a::after du CSS) -->
                    <a href="critique.php?id=<?= (int) $c['id_critique'] ?>"><?= e($c['titre']) ?></a>
                </h2>
            </div>

            <p class="meta"><?= e($c['artiste']) ?> – <em><?= e($c['album']) ?></em></p>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?= afficherEtoiles((int) $c['note']) ?>
                <span class="mention mention-<?= (int) $c['note'] ?>"><?= e(mentionNote((int) $c['note'])) ?></span>
            </div>

            <p class="extrait"><?= e(mb_strimwidth($c['contenu'], 0, 160, '…')) ?></p>

            <?php if ($c['categories']): ?>
                <div class="genres-carte">
                    <?php foreach (explode(', ', $c['categories']) as $genre): ?>
                        <span class="genre-etiquette"><?= e($genre) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="pied">
                <span class="auteur"><span class="avatar"><?= e(initiale($c['pseudo'])) ?></span><?= e($c['pseudo']) ?></span>
                <span><?= date('d/m/Y', strtotime($c['date_creation'])) ?></span>
                <span title="Commentaires"><i class="bi bi-chat-dots"></i> <?= (int) $c['nb_commentaires'] ?></span>

                <!-- Like en AJAX (David) : asset/app.js appelle api/like_critique.php.
                     Pour un visiteur, le serveur répond « Connectez-vous pour liker ». -->
                <button type="button"
                        class="btn-like ms-auto<?= $c['a_like'] ? ' liked' : '' ?>"
                        data-id="<?= (int) $c['id_critique'] ?>"
                        aria-label="J'aime cette critique"
                        title="<?= estConnecte() ? "J'aime / Je n'aime plus" : 'Connectez-vous pour aimer cette critique' ?>">
                    <span class="coeur">❤</span> <span class="like-count"><?= (int) $c['nb_likes'] ?></span>
                </button>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if (!$critiques): ?>
    <p class="vide">Aucune critique pour le moment… le disque est encore vierge.</p>
<?php endif; ?>

<!-- Affiché par asset/app.js quand aucune carte ne correspond aux filtres -->
<p id="aucun-resultat" class="vide" style="display: none;">Aucune critique ne correspond à ces critères. Essaie un autre genre !</p>
