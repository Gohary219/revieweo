<?php
/**
 * inscription.php — CONTRÔLEUR : création d'un compte
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 * Vue : vues/inscription.php — Modèle : modeles/utilisateur.php
 *
 * Fonctionnement :
 *  1. Le visiteur choisit un pseudo, un email et un mot de passe (saisi deux fois).
 *  2. Tout est vérifié côté serveur par validerInscription() : longueurs, email valide,
 *     mots de passe identiques, pseudo et email pas encore utilisés.
 *  3. Le compte est créé avec le rôle 1 (utilisateur) ; seul un admin peut le promouvoir.
 *  4. Post/Redirect/Get : après l'envoi, on redirige toujours. Ainsi, actualiser la page
 *     ne renvoie pas le formulaire une deuxième fois.
 */

require_once __DIR__ . '/includes/init.php';

// Déjà connecté ? Inutile de créer un compte.
if (estConnecte()) {
    rediriger('accueil.php');
}

if (estEnvoiFormulaire()) {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['password'] ?? '';

    $erreurs = validerInscription($pdo, $pseudo, $email, $motDePasse, $_POST['confirm'] ?? '');

    if (!$erreurs) {
        try {
            creerUtilisateur($pdo, $pseudo, $email, $motDePasse);
            ajouterFlash('msg ok', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
            rediriger('connexion.php');
        } catch (PDOException $e) {
            error_log($e->getMessage()); // le détail technique va dans les journaux, pas à l'écran
            $erreurs[] = 'Une erreur est survenue, veuillez réessayer plus tard.';
        }
    }

    // Erreurs : on les garde pour la page suivante, avec le pseudo et l'email déjà saisis
    // (jamais le mot de passe), puis on redirige vers le formulaire.
    foreach ($erreurs as $erreur) {
        ajouterFlash('msg err', $erreur);
    }
    $_SESSION['saisie_inscription'] = ['pseudo' => $pseudo, 'email' => $email];
    rediriger('inscription.php');
}

// Affichage du formulaire, prérempli après une erreur
$saisie = $_SESSION['saisie_inscription'] ?? ['pseudo' => '', 'email' => ''];
unset($_SESSION['saisie_inscription']);

afficherVue('inscription', [
    'titrePage' => 'Inscription',
    'pseudo'    => $saisie['pseudo'],
    'email'     => $saisie['email'],
]);
