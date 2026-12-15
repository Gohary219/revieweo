<?php
/**
 * includes/auth.php
 * Rôle : gérer la session de l'utilisateur et protéger les pages selon son rôle.
 * Rôles (voir cahier des charges) : 1 = utilisateur, 2 = critique, 3 = administrateur
 * À inclure en haut de chaque page protégée.
 *
 * Format de la session (identique au code de l'équipe) :
 * $_SESSION['user'] = ['id' => 5, 'pseudo' => 'Ethan', 'role' => 2];
 */

// On démarre la session seulement si elle n'est pas déjà démarrée.
// La session permet de "se souvenir" de l'utilisateur d'une page à l'autre.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Retourne true si un utilisateur est connecté.
 */
function estConnecte(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Retourne l'id de l'utilisateur connecté (0 si visiteur).
 */
function userId(): int
{
    return (int) ($_SESSION['user']['id'] ?? 0);
}

/**
 * Retourne le rôle de l'utilisateur connecté (0 si visiteur non connecté).
 */
function roleActuel(): int
{
    return (int) ($_SESSION['user']['role'] ?? 0);
}

/**
 * Protège une page : si l'utilisateur n'a pas le rôle minimum demandé,
 * on le redirige vers la connexion et on arrête le script.
 * Exemple : exigerRole(2); => réservé aux critiques et aux admins.
 * (Chaque rôle a accès aux fonctionnalités du rôle inférieur.)
 */
function exigerRole(int $roleMin): void
{
    if (!estConnecte() || roleActuel() < $roleMin) {
        header('Location: connexion.php');
        exit; // IMPORTANT : on stoppe le script après la redirection
    }
}