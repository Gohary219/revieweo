<?php
/**
 * admin/utilisateurs.php — CONTRÔLEUR : gestion des utilisateurs
 * Auteur : David MOUPAYA LAFOUMOU
 * Vue : vues/admin/utilisateurs.php — Modèle : modeles/utilisateur.php
 *
 * Actions (formulaires POST avec un champ « action ») :
 *   - changer_role : 3 admin, 2 critique, 1 utilisateur, 0 banni (le compte ne peut plus se connecter) ;
 *   - supprimer    : supprime le compte et tout ce qu'il a publié.
 * Sécurité : l'admin ne peut ni changer son propre rôle, ni supprimer son propre compte,
 * sinon le site pourrait se retrouver sans aucun administrateur.
 *
 * [Intégration] La suppression passait par un lien (GET) ; elle passe maintenant par un
 * formulaire POST, comme toutes les actions qui modifient la base.
 */

require_once __DIR__ . '/../config/auth_admin.php';

const ROLES_POSSIBLES = [
    ROLE_ADMIN       => 'Admin',
    ROLE_CRITIQUE    => 'Critique',
    ROLE_UTILISATEUR => 'Utilisateur',
    ROLE_BANNI       => 'Banni',
];

if (estEnvoiFormulaire()) {
    $idUser = (int) ($_POST['id_user'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($idUser === userId()) {
        ajouterFlash('msg err', 'Sécurité : vous ne pouvez pas modifier ni supprimer votre propre compte.');
    } elseif ($action === 'changer_role') {
        $role = (int) ($_POST['role'] ?? -1);
        if (array_key_exists($role, ROLES_POSSIBLES)) {
            changerRole($pdo, $idUser, $role);
            ajouterFlash('msg ok', "Le rôle de l'utilisateur a bien été mis à jour.");
        }
    } elseif ($action === 'supprimer') {
        supprimerUtilisateur($pdo, $idUser);
        ajouterFlash('msg ok', 'Utilisateur supprimé avec succès.');
    }

    rediriger('admin/utilisateurs.php');
}

afficherVue('admin/utilisateurs', [
    'titrePage'      => 'Utilisateurs',
    'users'          => listerUtilisateurs($pdo),
    'roles'          => ROLES_POSSIBLES,
    'currentAdminId' => userId(),
], 'admin');
