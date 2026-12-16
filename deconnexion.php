<?php
/**
 * deconnexion.php — CONTRÔLEUR : déconnexion
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * Pas de vue : on vide la session (deconnecterUtilisateur(), includes/auth.php),
 * puis on renvoie vers la page de connexion avec un message.
 */

require_once __DIR__ . '/includes/init.php';

if (estConnecte()) {
    deconnecterUtilisateur();
    ajouterFlash('msg ok', 'Vous êtes bien déconnecté.');
}

rediriger('connexion.php');
