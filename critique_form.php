<?php
/**
 * critique_form.php — CONTRÔLEUR : rédiger et publier une critique
 * Auteure : Meloïca MPEMBA
 * Vue : vues/critique_form.php — Modèles : critique, genre
 *
 * Réservé aux critiques (rôle 2) et aux administrateurs (rôle 3).
 * Étapes : lire le formulaire -> le vérifier -> enregistrer la critique et ses genres
 * -> ouvrir la page de la nouvelle critique. En cas d'erreur, le formulaire est
 * réaffiché avec ce qui a été saisi, pour ne rien avoir à retaper.
 */

require_once __DIR__ . '/includes/init.php';

exigerRole(ROLE_CRITIQUE);

// Formulaire vide au départ
$saisie = lireSaisieCritique([]);
$erreurs = [];

if (estEnvoiFormulaire()) {
    $saisie = lireSaisieCritique($_POST);
    $erreurs = validerCritique($saisie);

    if (!$erreurs) {
        try {
            $idCritique = creerCritique($pdo, $saisie, userId());
            ajouterFlash('msg ok', 'Ta critique a bien été publiée !');
            rediriger('critique.php?id=' . $idCritique);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreurs[] = "Erreur lors de l'enregistrement, réessaie.";
        }
    }
}

afficherVue('critique_form', [
    'titrePage' => 'Publier une critique',
    'saisie'    => $saisie,
    'erreurs'   => $erreurs,
    'genres'    => listerGenres($pdo),
]);
