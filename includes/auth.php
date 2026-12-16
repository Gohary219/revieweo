<?php
/**
 * includes/auth.php — Session de l'utilisateur et protection des pages selon son rôle
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * Chargé par includes/init.php. Un contrôleur protège sa page en une ligne :
 *   exigerRole(ROLE_CRITIQUE);   // page réservée aux critiques et aux admins
 *
 * Rôles (includes/config.php) : 0 = banni, 1 = utilisateur, 2 = critique, 3 = administrateur.
 * Chaque rôle a accès à tout ce que peuvent faire les rôles inférieurs.
 *
 * Contenu de la session une fois connecté :
 *   $_SESSION['id_user'] = 5;                                          // qui est connecté
 *   $_SESSION['user']    = ['id_user' => 5, 'pseudo' => 'Ethan', 'role' => 2];
 * Les pages n'y touchent pas directement : elles passent par les fonctions ci-dessous
 * (userId(), estAdmin()…), ce qui évite les fautes de frappe dans les clés.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Enregistre l'utilisateur dans la session après une connexion réussie.
 * session_regenerate_id() change l'identifiant de session : un identifiant volé ou
 * imposé avant la connexion devient inutilisable (attaque « fixation de session »).
 */
function connecterUtilisateur(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['id_user'] = (int) $user['id_user'];
    memoriserUtilisateur($user);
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
 * Range le pseudo et le rôle dans la session.
 */
function memoriserUtilisateur(array $user): void
{
    $_SESSION['user'] = [
        'id_user' => (int) $user['id_user'],
        'pseudo'  => $user['pseudo'],
        'role'    => (int) $user['role'],
    ];
}

/**
 * Recharge le compte depuis la base à chaque page. Pourquoi ? La session est une copie :
 * sans ce rechargement, un utilisateur promu critique devrait se reconnecter pour voir
 * son nouveau menu, et un utilisateur banni resterait connecté jusqu'à sa déconnexion.
 */
function synchroniserSession(PDO $pdo): void
{
    $id = (int) ($_SESSION['id_user'] ?? 0);
    $user = $id > 0 ? trouverUtilisateurParId($pdo, $id) : false;

    // Visiteur, compte supprimé, ou banni pendant qu'il était connecté : plus de session
    if ($user === false || (int) $user['role'] === ROLE_BANNI) {
        unset($_SESSION['id_user'], $_SESSION['user']);
        return;
    }

    memoriserUtilisateur($user);
}

synchroniserSession($pdo);

function estConnecte(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Id de l'utilisateur connecté (0 pour un visiteur).
 */
function userId(): int
{
    return $_SESSION['user']['id_user'] ?? 0;
}

/**
 * Pseudo de l'utilisateur connecté ('' pour un visiteur).
 */
function pseudoActuel(): string
{
    return $_SESSION['user']['pseudo'] ?? '';
}

/**
 * Rôle de l'utilisateur connecté (0 pour un visiteur, comme un compte banni : aucun droit).
 */
function roleActuel(): int
{
    return $_SESSION['user']['role'] ?? 0;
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
 * true si l'utilisateur connecté peut modifier ou supprimer cette critique :
 * c'est son auteur, ou c'est un administrateur (cahier des charges 5.3 et 5.4).
 */
function peutGererCritique(int $idAuteur): bool
{
    return estConnecte() && (userId() === $idAuteur || estAdmin());
}

/**
 * Restriction d'auteur à donner aux fonctions de gestion du modèle des critiques :
 * l'id de l'utilisateur pour un critique (il ne gère que ses critiques),
 * null pour un administrateur (il gère toutes les critiques).
 */
function auteurImpose(): ?int
{
    return estAdmin() ? null : userId();
}

/**
 * Protège une page : l'utilisateur doit avoir au moins le rôle demandé.
 *   - visiteur non connecté       -> redirection vers la page de connexion ;
 *   - connecté mais rôle trop bas -> erreur 403 (accès refusé).
 */
function exigerRole(int $roleMin): void
{
    if (!estConnecte()) {
        ajouterFlash('msg err', 'Connectez-vous pour accéder à cette page.');
        rediriger('connexion.php');
    }

    if (roleActuel() < $roleMin) {
        afficherErreur(403, "Accès refusé : vous n'avez pas les droits nécessaires pour voir cette page.");
    }
}
