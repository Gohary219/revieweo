<?php
/**
 * critique.php — CONTRÔLEUR : page de détail d'une critique (critique.php?id=12)
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 * Vue : vues/critique.php — Modèles : critique, commentaire, like
 *
 * Tout le monde peut lire la critique et ses commentaires (cahier des charges 5.1).
 * Un membre connecté peut en plus :
 *   - aimer la critique ou retirer son « j'aime » (formulaire de secours : avec JavaScript,
 *     le bouton passe par api/like_critique.php sans recharger la page) ;
 *   - publier un commentaire.
 * Après chaque action, la page se redirige vers elle-même (Post/Redirect/Get) :
 * actualiser le navigateur ne renvoie pas l'action une deuxième fois.
 */

require_once __DIR__ . '/includes/init.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$critique = $id ? trouverCritique($pdo, $id) : false;

if ($critique === false) {
    afficherErreur(404, "Cette critique n'existe pas (ou a été supprimée).");
}

// --- Actions (j'aime / commentaire) ---
if (estEnvoiFormulaire()) {
    if (!estConnecte()) {
        ajouterFlash('msg err', 'Vous devez être connecté pour faire cela.');
        rediriger('connexion.php');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'like') {
        basculerLike($pdo, userId(), $id);
    } elseif ($action === 'commenter') {
        $contenu = trim($_POST['contenu'] ?? '');
        $erreur = validerCommentaire($contenu);

        if ($erreur !== null) {
            ajouterFlash('msg err', $erreur);
        } else {
            ajouterCommentaire($pdo, $contenu, userId(), $id);
            ajouterFlash('msg ok', 'Commentaire ajouté.');
        }
    }

    rediriger('critique.php?id=' . $id);
}

// --- Affichage ---
afficherVue('critique', [
    'titrePage'    => $critique['titre'],
    'critique'     => $critique,
    'aLike'        => estConnecte() && aDejaLike($pdo, userId(), $id),
    'commentaires' => listerCommentairesDeCritique($pdo, $id),
]);
