<?php
/**
 * vues/partiels/formulaire_critique.php — VUE : champs du formulaire d'une critique
 * Auteure : Meloïca MPEMBA
 *
 * Partagé par la publication (vues/critique_form.php) et la modification
 * (vues/critique_modifier.php) : les deux pages ont exactement les mêmes champs,
 * on ne les écrit donc qu'une fois.
 *
 * Variables reçues :
 *   $saisie       valeurs à afficher (titre, album, artiste, contenu, note, genres)
 *   $genres       tous les genres, pour les cases à cocher
 *   $texteBouton  libellé du bouton d'envoi
 *
 * Les maxlength reprennent les limites du modèle (modeles/critique.php) : le navigateur
 * bloque la saisie trop longue, et le serveur revérifie de toute façon.
 */

// Variables fournies par le contrôleur (afficherVue()) : déclarées ici pour l'éditeur de code
/** @var array $saisie */
/** @var array $genres */
/** @var string $texteBouton */
?>
<form method="post" class="carte-retro p-4 mb-3">
    <div class="mb-3">
        <label for="titre" class="form-label fw-semibold">Titre de la critique</label>
        <input type="text" id="titre" name="titre" class="form-control" required maxlength="<?= TITRE_MAX ?>"
               value="<?= e($saisie['titre']) ?>">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="album" class="form-label fw-semibold">Album</label>
            <input type="text" id="album" name="album" class="form-control" required maxlength="<?= ALBUM_MAX ?>"
                   value="<?= e($saisie['album']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label for="artiste" class="form-label fw-semibold">Artiste</label>
            <input type="text" id="artiste" name="artiste" class="form-control" required maxlength="<?= ARTISTE_MAX ?>"
                   value="<?= e($saisie['artiste']) ?>">
        </div>
    </div>

    <!-- Note en étoiles cliquables : 5 boutons radio name="note" cachés, dont les <label>
         sont les étoiles. asset/app.js les allume au survol et affiche la mention. -->
    <div class="mb-3">
        <span class="form-label fw-semibold d-block">Note</span>
        <div class="d-flex align-items-center flex-wrap">
            <div class="choix-etoiles" role="radiogroup" aria-label="Note de 1 à 5">
                <?php for ($n = 1; $n <= 5; $n++): ?>
                    <input type="radio" name="note" id="note-<?= $n ?>" value="<?= $n ?>" required
                        <?= (int) $saisie['note'] === $n ? 'checked' : '' ?>>
                    <label for="note-<?= $n ?>" title="<?= $n ?> / 5 – <?= mentionNote($n) ?>">★</label>
                <?php endfor; ?>
            </div>
            <span class="mention-choisie"><?= (int) $saisie['note'] ? mentionNote((int) $saisie['note']) : 'Choisis une note' ?></span>
        </div>
    </div>

    <div class="mb-3">
        <label for="contenu" class="form-label fw-semibold">Ta critique</label>
        <textarea id="contenu" name="contenu" rows="8" class="form-control" required><?= e($saisie['contenu']) ?></textarea>
    </div>

    <!-- Genres : cases à cocher affichées en pastilles cliquables (style .choix-genres) -->
    <fieldset class="mb-4">
        <legend class="form-label fw-semibold fs-6">Genres (au moins un)</legend>
        <div class="choix-genres">
            <?php foreach ($genres as $genre): ?>
                <?php $idGenre = (int) $genre['id_categorie']; ?>
                <input type="checkbox" name="genres[]" id="genre-<?= $idGenre ?>" value="<?= $idGenre ?>"
                    <?= in_array($idGenre, $saisie['genres'], true) ? 'checked' : '' ?>>
                <label for="genre-<?= $idGenre ?>"><?= e($genre['nom']) ?></label>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning fw-bold"><?= e($texteBouton) ?></button>
        <a href="dashboard.php" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>
