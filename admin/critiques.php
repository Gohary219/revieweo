<?php
/**
 * admin/critiques.php — CONTRÔLEUR : gestion de toutes les critiques et modération des commentaires
 * Auteur : David MOUPAYA LAFOUMOU
 * Vue : vues/admin/critiques.php — Modèles : critique, commentaire
 *
 * Actions possibles (toutes envoyées en POST, avec un champ « action ») :
 *   - epingler             : épingle / désépingle une critique (« Coup de cœur » de l'accueil) ;
 *   - supprimer_critique   : supprime une critique ;
 *   - supprimer_commentaire: supprime un commentaire (modération).
 * Pour modifier une critique, l'admin passe par critique_modifier.php (page de Meloïca),
 * qui l'autorise à modifier n'importe quelle critique.
 *
 * [Intégration] Les actions passaient par des liens (GET) ; elles passent maintenant par
 * des formulaires POST : un lien de suppression pouvait être déclenché à l'insu de
 * l'admin (lien piégé dans une page, préchargement du navigateur…).
 */

require_once __DIR__ . '/../config/auth_admin.php';

if (estEnvoiFormulaire()) {
    $id = (int) ($_POST['id'] ?? 0);

    switch ($_POST['action'] ?? '') {
        case 'epingler':
            basculerEpingle($pdo, $id);
            ajouterFlash('msg ok', "Statut d'épinglage mis à jour.");
            break;
        case 'supprimer_critique':
            supprimerCritique($pdo, $id, null); // null : l'admin n'est pas limité à ses critiques
            ajouterFlash('msg ok', 'Critique supprimée.');
            break;
        case 'supprimer_commentaire':
            supprimerCommentaire($pdo, $id);
            ajouterFlash('msg ok', 'Commentaire modéré (supprimé).');
            break;
    }

    // Post/Redirect/Get : actualiser la page ne relance pas l'action
    rediriger('admin/critiques.php');
}

afficherVue('admin/critiques', [
    'titrePage'    => 'Critiques & modération',
    'critiques'    => listerCritiquesAdmin($pdo),
    'commentaires' => listerTousCommentaires($pdo),
], 'admin');
