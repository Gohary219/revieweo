<?php
/**
 * connexion.php — CONTRÔLEUR : connexion d'un utilisateur
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 * Vue : vues/connexion.php — Modèle : modeles/utilisateur.php
 *
 * Fonctionnement :
 *  1. L'utilisateur envoie son email et son mot de passe.
 *  2. On cherche le compte par son email.
 *  3. password_verify() compare le mot de passe saisi avec l'empreinte enregistrée
 *     (le vrai mot de passe n'est jamais stocké, voir creerUtilisateur()).
 *  4. Si c'est bon : on remplit la session et on va à l'accueil.
 *     Sinon : message volontairement vague (on ne dit pas si c'est l'email ou le mot de
 *     passe qui est faux, pour ne pas aider quelqu'un qui essaie de deviner des comptes).
 *  Un compte banni (rôle 0) ne peut pas se connecter.
 */

require_once __DIR__ . '/includes/init.php';

// Déjà connecté ? Inutile de rester ici.
if (estConnecte()) {
    rediriger('accueil.php');
}

$email = '';

if (estEnvoiFormulaire()) {
    $email = trim($_POST['email'] ?? '');
    $user = trouverUtilisateurParEmail($pdo, $email);

    if ($user === false || !password_verify($_POST['password'] ?? '', $user['password'])) {
        ajouterFlash('msg err', 'Identifiant ou mot de passe incorrect.');
    } elseif ((int) $user['role'] === ROLE_BANNI) {
        ajouterFlash('msg err', 'Ce compte a été suspendu par un administrateur.');
    } else {
        connecterUtilisateur($user);
        ajouterFlash('msg ok', 'Bienvenue ' . $user['pseudo'] . ' !');
        rediriger('accueil.php');
    }
}

// Formulaire (première visite ou erreur) : l'email est réaffiché pour ne pas le retaper
afficherVue('connexion', ['titrePage' => 'Connexion', 'email' => $email]);
