<?php
/**
 * critique_modifier.php — CONTRÔLEUR : modifier une critique (critique_modifier.php?id=12)
 * Auteure : Meloïca MPEMBA
 * Vue : vues/critique_modifier.php — Modèles : critique, genre
 *
 * Règle de gestion : un critique ne modifie que SES critiques ; l'administrateur peut
 * modifier n'importe laquelle (cahier des charges 5.4). auteurImpose() (includes/auth.php)
 * donne la restriction à appliquer : l'id du critique, ou null pour l'admin.
 */

require_once __DIR__ . '/includes/init.php';

exigerRole(ROLE_CRITIQUE);

$id = (int) ($_GET['id'] ?? 0);
$critique = trouverCritiqueAGerer($pdo, $id, auteurImpose());

// Inexistante, ou qui appartient à quelqu'un d'autre : même réponse dans les deux cas,
// pour ne pas révéler quelles critiques existent.
if ($critique === false) {
    afficherErreur(403, "Accès refusé : cette critique n'existe pas ou ne t'appartient pas.");
}

// Au départ, le formulaire montre la critique telle qu'elle est en base
$saisie = lireSaisieCritique($critique + ['genres' => idsGenresDeCritique($pdo, $id)]);
$erreurs = [];

if (estEnvoiFormulaire()) {
    $saisie = lireSaisieCritique($_POST);
    $erreurs = validerCritique($saisie);

    if (!$erreurs) {
        try {
            modifierCritique($pdo, $id, $saisie, auteurImpose());
            ajouterFlash('msg ok', 'La critique a bien été modifiée.');
            rediriger('critique.php?id=' . $id);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreurs[] = 'Erreur lors de la modification, réessaie.';
        }
    }
}

afficherVue('critique_modifier', [
    'titrePage'    => 'Modifier une critique',
    'idCritique'   => $id,
    // L'admin voit qu'il modifie la critique de quelqu'un d'autre
    'modeAdmin'    => (int) $critique['id_user'] !== userId(),
    'saisie'       => $saisie,
    'erreurs'      => $erreurs,
    'genres'       => listerGenres($pdo),
]);
