<?php
/**
 * deconnexion.php — Déconnexion
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * On retire l'utilisateur de la session, on régénère l'identifiant de session
 * (sécurité), puis on renvoie vers la page de connexion avec un message.
 *
 * [Intégration] Modifications du chef de projet :
 *  - includes/auth.php remplace config.php + bdd.php + session_start() ;
 *  - deconnecterUtilisateur() vide toute la session commune (id_user ET user),
 *    sinon l'utilisateur restait connecté sur les pages critique et admin ;
 *  - le second "if" identique au premier a été simplifié.
 */

require_once __DIR__ . "/includes/auth.php";      // session
require_once __DIR__ . "/includes/fonctions.php"; // ajouterFlash()

// Personne n'est connecté : rien à faire
if (!estConnecte()) {
    header("Location: connexion.php");
    exit;
}

deconnecterUtilisateur();
ajouterFlash("msg ok", "Vous êtes bien déconnecté.");
header("Location: connexion.php");
exit;
