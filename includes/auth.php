<?php
/**
 * includes/auth.php
 * Rôle : gérer la session de l'utilisateur et protéger les pages selon son rôle.
 * Rôles : 1 = utilisateur, 2 = critique, 3 = administrateur
 * À inclure en haut de chaque page protégée.
 */

// On démarre la session seulement si elle n'est pas déjà démarrée.
// La session permet de "se souvenir" de l'utilisateur d'une page à l'autre.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Retourne true si un utilisateur est connecté.
 * Au moment de la connexion, on stockera son id dans $_SESSION['user_id'].
 */
function estConnecte(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Retourne le rôle de l'utilisateur connecté (0 si visiteur non connecté).
 */
function roleActuel(): int
{
    return $_SESSION['role'] ?? 0;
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