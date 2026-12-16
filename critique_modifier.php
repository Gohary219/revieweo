<?php
/**
 * critique_modifier.php — Modifier une critique (utilisation : critique_modifier.php?id=12)
 * Auteure : Meloïca MPEMBA
 *
 * Rôle : permettre à un critique de modifier SES PROPRES critiques.
 * Tables utilisées : critique, categorie, appartenir (liaison critique <-> genre).
 *
 * [Intégration] Modifications du chef de projet :
 *  - requêtes adaptées au script SQL commun de Matthias (revieweo.sql) :
 *      critique.id          -> critique.id_critique
 *      categorie.id         -> categorie.id_categorie
 *      critique_categorie   -> appartenir
 *  - l'administrateur peut modifier N'IMPORTE QUELLE critique (cahier des charges 5.4) ;
 *    un critique reste limité à ses propres critiques ;
 *  - require_once + constante ROLE_CRITIQUE au lieu du chiffre 2 ;
 *  - mise en forme Bootstrap + header et footer communs ;
 *  - thème rétro : note choisie avec des étoiles cliquables, genres en pastilles.
 */

require_once __DIR__ . '/includes/auth.php';   // session + connexion PDO ($pdo) + fonctions de protection
require_once __DIR__ . '/includes/design.php'; // mentionNote() pour les étoiles

exigerRole(ROLE_CRITIQUE); // réservé aux critiques (2) et aux admins (3)

// L'id de la critique arrive dans l'URL (?id=12). (int) force un nombre entier.
$id = (int) ($_GET['id'] ?? 0);

// Règle de gestion : un critique ne modifie que ses propres critiques.
// - critique : on ajoute "AND id_user = ?" à la requête ;
// - admin    : pas de restriction (il gère toutes les critiques).
$filtreAuteur = estAdmin() ? '' : ' AND id_user = ?';
$paramsAuteur = estAdmin() ? [] : [userId()];

// On charge la critique ET on vérifie qu'elle appartient à l'utilisateur connecté.
$stmt = $pdo->prepare('SELECT * FROM critique WHERE id_critique = ?' . $filtreAuteur);
$stmt->execute(array_merge([$id], $paramsAuteur));
$critique = $stmt->fetch();

// Critique inexistante ou qui appartient à quelqu'un d'autre : accès refusé
if (!$critique) {
    http_response_code(403);
    die('Accès refusé : cette critique n\'existe pas ou ne t\'appartient pas.');
}

$erreurs = [];

// Liste de tous les genres (pour les cases à cocher)
$genres = $pdo->query('SELECT id_categorie, nom FROM categorie ORDER BY nom')->fetchAll();

// Genres actuellement liés à la critique (pour pré-cocher les cases)
$stmt = $pdo->prepare('SELECT id_categorie FROM appartenir WHERE id_critique = ?');
$stmt->execute([$id]);
$genresChoisis = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

// Valeurs affichées dans le formulaire : celles de la base au départ
$donnees = [
    'titre'   => $critique['titre'],
    'album'   => $critique['album'],
    'artiste' => $critique['artiste'],
    'contenu' => $critique['contenu'],
    'note'    => $critique['note'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupération des champs envoyés
    $donnees['titre']   = trim($_POST['titre'] ?? '');
    $donnees['album']   = trim($_POST['album'] ?? '');
    $donnees['artiste'] = trim($_POST['artiste'] ?? '');
    $donnees['contenu'] = trim($_POST['contenu'] ?? '');
    $donnees['note']    = (int) ($_POST['note'] ?? 0);
    $genresChoisis      = array_map('intval', (array) ($_POST['genres'] ?? []));

    // 2. Validation côté serveur
    if ($donnees['titre'] === '' || $donnees['album'] === '' || $donnees['artiste'] === '') {
        $erreurs[] = 'Le titre, l\'album et l\'artiste sont obligatoires.';
    }
    // [Intégration] la colonne titre de la base est limitée à 50 caractères (revieweo.sql) :
    // sans ce contrôle, un titre plus long faisait échouer l'enregistrement.
    if (mb_strlen($donnees['titre']) > 50) {
        $erreurs[] = 'Le titre ne doit pas dépasser 50 caractères.';
    }
    if ($donnees['contenu'] === '') {
        $erreurs[] = 'Le contenu de la critique est obligatoire.';
    }
    if ($donnees['note'] < 1 || $donnees['note'] > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }
    if (count($genresChoisis) === 0) {
        $erreurs[] = 'Choisis au moins un genre.';
    }

    // 3. Mise à jour en base
    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction(); // tout réussit ensemble, ou rien

            // On remet le filtre auteur dans l'UPDATE : double sécurité
            $stmt = $pdo->prepare(
                'UPDATE critique
                 SET titre = ?, album = ?, artiste = ?, contenu = ?, note = ?
                 WHERE id_critique = ?' . $filtreAuteur
            );
            $stmt->execute(array_merge([
                $donnees['titre'], $donnees['album'], $donnees['artiste'],
                $donnees['contenu'], $donnees['note'], $id,
            ], $paramsAuteur));

            // Pour les genres : on supprime les anciens liens puis on remet les nouveaux
            $pdo->prepare('DELETE FROM appartenir WHERE id_critique = ?')->execute([$id]);
            $lien = $pdo->prepare(
                'INSERT INTO appartenir (id_critique, id_categorie) VALUES (?, ?)'
            );
            foreach (array_unique($genresChoisis) as $idGenre) {
                $lien->execute([$id, $idGenre]);
            }

            $pdo->commit();
            header('Location: critique_modifier.php?id=' . $id . '&modifie=1');
            exit;

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'Erreur lors de la modification, réessaie.';
        }
    }
}

$titrePage = 'Modifier une critique';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="titre-groovy mb-4" style="color: var(--orange)"><i class="bi bi-pencil me-2"></i>Modifier
            <?= (int) $critique['id_user'] === userId() ? 'ma critique' : 'la critique (mode administrateur)' ?></h1>

        <?php if (isset($_GET['modifie'])): ?>
            <div class="alert alert-success">
                La critique a bien été modifiée.
                <a href="critique.php?id=<?= (int) $id ?>" class="alert-link">La voir</a>
            </div>
        <?php endif; ?>

        <?php foreach ($erreurs as $erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endforeach; ?>

        <form method="post" class="carte-retro p-4 mb-3">
            <div class="mb-3">
                <label for="titre" class="form-label fw-semibold">Titre</label>
                <input type="text" id="titre" name="titre" class="form-control" required maxlength="50"
                       value="<?= htmlspecialchars($donnees['titre']) ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="album" class="form-label fw-semibold">Album</label>
                    <input type="text" id="album" name="album" class="form-control" required maxlength="150"
                           value="<?= htmlspecialchars($donnees['album']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="artiste" class="form-label fw-semibold">Artiste</label>
                    <input type="text" id="artiste" name="artiste" class="form-control" required maxlength="100"
                           value="<?= htmlspecialchars($donnees['artiste']) ?>">
                </div>
            </div>
            <!-- [Intégration] Note avec des étoiles cliquables : ce sont 5 boutons radio name="note"
                 (cachés), leurs <label> sont les étoiles. asset/app.js les allume et affiche la mention. -->
            <div class="mb-3">
                <span class="form-label fw-semibold d-block">Note</span>
                <div class="d-flex align-items-center flex-wrap">
                    <div class="choix-etoiles" role="radiogroup" aria-label="Note de 1 à 5">
                        <?php for ($n = 1; $n <= 5; $n++): ?>
                            <input type="radio" name="note" id="note-<?= $n ?>" value="<?= $n ?>" required
                                <?= (int) $donnees['note'] === $n ? 'checked' : '' ?>>
                            <label for="note-<?= $n ?>" title="<?= $n ?> / 5 – <?= mentionNote($n) ?>">★</label>
                        <?php endfor; ?>
                    </div>
                    <span class="mention-choisie"><?= (int) $donnees['note'] ? mentionNote((int) $donnees['note']) : 'Choisis une note' ?></span>
                </div>
            </div>
            <div class="mb-3">
                <label for="contenu" class="form-label fw-semibold">Texte de la critique</label>
                <textarea id="contenu" name="contenu" rows="8" class="form-control" required><?= htmlspecialchars($donnees['contenu']) ?></textarea>
            </div>

            <fieldset class="mb-4">
                <legend class="form-label fw-semibold fs-6">Genres (au moins un)</legend>
                <!-- [Intégration] cases à cocher affichées en pastilles cliquables (style .choix-genres) -->
                <div class="choix-genres">
                    <?php foreach ($genres as $genre): ?>
                        <input type="checkbox" name="genres[]"
                               id="genre-<?= (int) $genre['id_categorie'] ?>"
                               value="<?= (int) $genre['id_categorie'] ?>"
                            <?= in_array((int) $genre['id_categorie'], $genresChoisis, true) ? 'checked' : '' ?>>
                        <label for="genre-<?= (int) $genre['id_categorie'] ?>"><?= htmlspecialchars($genre['nom']) ?></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-bold">Enregistrer les modifications</button>
                <a href="dashboard.php" class="btn btn-outline-secondary">Retour</a>
            </div>
        </form>

        <!-- Formulaire séparé pour supprimer : envoie l'id en POST à critique_supprimer.php -->
        <form method="post" action="critique_supprimer.php"
              onsubmit="return confirm('Supprimer définitivement cette critique ?');">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>Supprimer cette critique
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
