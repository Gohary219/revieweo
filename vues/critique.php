<?php
/**
 * vues/critique.php — VUE : détail d'une critique et ses commentaires
 * Auteur : Ethan ROUSSEAU-FILIPPINI — Contrôleur : critique.php
 *
 * Variables reçues :
 *   $critique     la critique (voir trouverCritique())
 *   $aLike        true si l'utilisateur connecté aime déjà cette critique
 *   $commentaires ses commentaires, du plus ancien au plus récent
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $critique */
/** @var bool $aLike */
/** @var array $commentaires */
$id = (int) $critique['id_critique'];
?>
<a class="retour" href="accueil.php"><i class="bi bi-arrow-left"></i> Retour aux critiques</a>

<article class="critique detail-critique<?= $critique['epingle'] ? ' epingle' : '' ?>">
    <?php if ($critique['epingle']): ?><span class="badge-epingle">📌 Coup de cœur</span><?php endif; ?>

    <div class="colonne-visuels">
        <!-- Grande pochette : le vinyle sorti tourne (includes/design.php) -->
        <?= pochette($critique['album'], $critique['artiste'], 'lg') ?>

        <!-- Photo de l'artiste façon Polaroid, si on l'a (asset/artistes/, voir photoArtiste()).
             Pas de photo (artiste ajouté récemment) : seule la pochette s'affiche. -->
        <?php $photo = photoArtiste($critique['artiste']); ?>
        <?php if ($photo !== null): ?>
            <figure class="polaroid">
                <img src="<?= e($photo) ?>" alt="Photo de <?= e($critique['artiste']) ?>" width="500" height="500" loading="lazy">
                <figcaption><?= e($critique['artiste']) ?></figcaption>
            </figure>
        <?php endif; ?>
    </div>

    <div>
        <div class="critique-tete">
            <h1><?= e($critique['titre']) ?></h1>
        </div>

        <p class="meta fs-5"><?= e($critique['artiste']) ?> – <em><?= e($critique['album']) ?></em></p>

        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
            <?= afficherEtoiles((int) $critique['note']) ?>
            <span class="mention mention-<?= (int) $critique['note'] ?>"><?= e(mentionNote((int) $critique['note'])) ?></span>
        </div>

        <div class="pied">
            <span class="auteur"><span class="avatar"><?= e(initiale($critique['pseudo'])) ?></span><?= e($critique['pseudo']) ?></span>
            <span><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($critique['date_creation'])) ?></span>
            <?php if ($critique['categories']): ?>
                <?php foreach (explode(', ', $critique['categories']) as $genre): ?>
                    <span class="genre-etiquette"><?= e($genre) ?></span>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- nl2br : les retours à la ligne du texte deviennent des <br> (après e(), pour rester sûr) -->
        <div class="contenu"><?= nl2br(e($critique['contenu'])) ?></div>

        <div class="actions">
            <?php if (estConnecte()): ?>
                <!-- Formulaire classique : marche sans JavaScript. Avec JavaScript, app.js
                     intercepte le clic (grâce à data-id) et passe par AJAX avec l'explosion de cœurs. -->
                <form method="post" action="critique.php?id=<?= $id ?>">
                    <input type="hidden" name="action" value="like">
                    <button type="submit" class="btn-like<?= $aLike ? ' liked' : '' ?>" data-id="<?= $id ?>">
                        <span class="coeur">❤</span>
                        <span class="like-libelle"><?= $aLike ? "Je n'aime plus" : "J'aime" ?></span>
                        (<span class="like-count"><?= (int) $critique['nb_likes'] ?></span>)
                    </button>
                </form>
            <?php else: ?>
                <span class="text-muted"><span class="coeur">❤</span> <?= (int) $critique['nb_likes'] ?> j'aime –
                    <a href="connexion.php">connectez-vous</a> pour aimer cette critique</span>
            <?php endif; ?>

            <?php // Modifier / Supprimer : seulement pour l'auteur de la critique et pour l'admin ?>
            <?php if (peutGererCritique((int) $critique['id_user'])): ?>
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
        <div class="commentaire apparition">
            <span class="avatar"><?= e(initiale($m['pseudo'])) ?></span>
            <div class="commentaire-bulle">
                <div class="commentaire-meta">
                    <strong><?= e($m['pseudo']) ?></strong>
                    – <?= date('d/m/Y H:i', strtotime($m['date_creation'])) ?>
                </div>
                <p><?= nl2br(e($m['contenu'])) ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (estConnecte()): ?>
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
