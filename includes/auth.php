<?php
/**
 * includes/auth.php
 * Session de l'utilisateur et protection des pages selon son rôle.
 * À inclure en haut de chaque page qui a besoin de savoir qui est connecté.
 *
 *   require_once __DIR__ . '/includes/auth.php';
 *   exigerRole(ROLE_CRITIQUE);   // page réservée aux critiques et aux admins
 *
 * Rôles (voir includes/config.php) : 1 = utilisateur, 2 = critique, 3 = administrateur.
 *
 * Format de session commun à tout le projet :
 *   $_SESSION['id_user'] = 5;
 *   $_SESSION['user']    = ['id' => 5, 'id_user' => 5, 'pseudo' => 'Ethan', 'role' => 2];
 * ('id' et 'id_user' contiennent la même valeur, pour que toutes les pages de l'équipe
 *  trouvent l'information sous le nom qu'elles utilisent.)
 *
 * Responsable : Enayatullah GOHARY (chef de projet)
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Enregistre l'utilisateur dans la session après une connexion réussie.
 * $user doit contenir au moins id_user, pseudo et role.
 */
function connecterUtilisateur(array $user): void
{
    session_regenerate_id(true); // protège contre le vol de session
    $_SESSION['id_user'] = (int) $user['id_user'];
    $_SESSION['user'] = [
        'id'      => (int) $user['id_user'],
        'id_user' => (int) $user['id_user'],
        'pseudo'  => $user['pseudo'],
        'role'    => (int) $user['role'],
    ];
}

/**
 * Retire l'utilisateur de la session (déconnexion).
 */
function deconnecterUtilisateur(): void
{
    unset($_SESSION['id_user'], $_SESSION['user']);
    session_regenerate_id(true);
}

/**
 * Met la session à jour à partir de la base, à chaque page :
 * - un changement de rôle fait par l'admin s'applique tout de suite ;
 * - un compte supprimé est déconnecté automatiquement.
 */
function synchroniserSession(PDO $pdo): void
{
    $id = (int) ($_SESSION['id_user'] ?? 0);

    if ($id <= 0) {
        unset($_SESSION['user']); // personne de connecté
        return;
    }

    $requete = $pdo->prepare('SELECT id_user, pseudo, role FROM user WHERE id_user = ?');
    $requete->execute([$id]);
    $user = $requete->fetch();

    // Compte supprimé, ou banni par l'administrateur pendant qu'il était connecté
    if ($user === false || (int) $user['role'] === ROLE_BANNI) {
        unset($_SESSION['id_user'], $_SESSION['user']);
        return;
    }

    $_SESSION['user'] = [
        'id'      => (int) $user['id_user'],
        'id_user' => (int) $user['id_user'],
        'pseudo'  => $user['pseudo'],
        'role'    => (int) $user['role'],
    ];
}

synchroniserSession($pdo);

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
    return (int) ($_SESSION['user']['id_user'] ?? 0);
}

/**
 * Retourne le pseudo de l'utilisateur connecté ('' si visiteur).
 */
function pseudoActuel(): string
{
    return (string) ($_SESSION['user']['pseudo'] ?? '');
}

/**
 * Retourne le rôle de l'utilisateur connecté (0 si visiteur).
 */
function roleActuel(): int
{
    return (int) ($_SESSION['user']['role'] ?? 0);
}

function estCritique(): bool
{
    return roleActuel() >= ROLE_CRITIQUE;
}

function estAdmin(): bool
{
    return roleActuel() >= ROLE_ADMIN;
}

/**
 * Retourne true si l'utilisateur connecté peut modifier / supprimer cette critique :
 * c'est son auteur, ou c'est un administrateur (cahier des charges 5.3 et 5.4).
 */
function peutGererCritique(int $idAuteur): bool
{
    return estConnecte() && (userId() === $idAuteur || estAdmin());
}

/**
 * Protège une page : l'utilisateur doit avoir au moins le rôle demandé.
 * - visiteur non connecté      -> redirection vers la page de connexion
 * - connecté mais rôle trop bas -> erreur 403 (accès refusé)
 * Exemple : exigerRole(ROLE_CRITIQUE);
 */
function exigerRole(int $roleMin = ROLE_UTILISATEUR): void
{
    if (!estConnecte()) {
        header('Location: ' . BASE_URL . '/connexion.php');
        exit; // IMPORTANT : on stoppe le script après la redirection
    }

    if (roleActuel() < $roleMin) {
        http_response_code(403);
        echo '<p>Accès refusé : vous n\'avez pas les droits nécessaires pour voir cette page.</p>';
        echo '<p><a href="' . BASE_URL . '/accueil.php">Retour à l\'accueil</a></p>';
        exit;
    }
}

/**
 * Raccourci : page réservée aux utilisateurs connectés (tous rôles).
 */
function exigerConnexion(): void
{
    exigerRole(ROLE_UTILISATEUR);
}
