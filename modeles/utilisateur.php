<?php
/**
 * modeles/utilisateur.php — MODÈLE des utilisateurs (table user)
 *
 * Rôle dans le MVC : toutes les requêtes SQL sur les comptes sont ici.
 * Origine des requêtes :
 *   - inscription et connexion : Ethan ROUSSEAU-FILIPPINI ;
 *   - gestion des comptes par l'admin : David MOUPAYA LAFOUMOU ;
 *   - rechargement de la session à chaque page : Enayatullah GOHARY (includes/auth.php).
 */

const PSEUDO_MIN       = 2;
const PSEUDO_MAX       = 50;  // règle d'Ethan (la colonne user.pseudo accepte 100 caractères)
const EMAIL_MAX        = 250; // longueur de la colonne user.email
const MOT_DE_PASSE_MIN = 8;

/**
 * Le compte qui correspond à un email (pour la connexion), ou false.
 * On récupère aussi le hash du mot de passe, pour le vérifier avec password_verify().
 */
function trouverUtilisateurParEmail(PDO $pdo, string $email): array|false
{
    $requete = $pdo->prepare('SELECT id_user, pseudo, password, role FROM user WHERE email = ?');
    $requete->execute([$email]);
    return $requete->fetch();
}

/**
 * Pseudo et rôle actuels d'un compte, ou false s'il a été supprimé.
 * Appelée à chaque page par includes/auth.php pour tenir la session à jour.
 */
function trouverUtilisateurParId(PDO $pdo, int $id): array|false
{
    $requete = $pdo->prepare('SELECT id_user, pseudo, role FROM user WHERE id_user = ?');
    $requete->execute([$id]);
    return $requete->fetch();
}

/**
 * Vérifie les champs de l'inscription. Renvoie les erreurs rangées par champ
 * (tableau vide = tout est bon). Contrôle aussi que le pseudo et l'email ne sont
 * pas déjà utilisés : la base exige qu'ils soient uniques.
 */
function validerInscription(PDO $pdo, string $pseudo, string $email, string $motDePasse, string $confirmation): array
{
    $erreurs = [];

    if (mb_strlen($pseudo) < PSEUDO_MIN || mb_strlen($pseudo) > PSEUDO_MAX) {
        $erreurs['pseudo'] = 'Le pseudo doit contenir entre ' . PSEUDO_MIN . ' et ' . PSEUDO_MAX . ' caractères.';
    } elseif (valeurDejaPrise($pdo, 'pseudo', $pseudo)) {
        $erreurs['pseudo'] = 'Le pseudo est déjà pris.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > EMAIL_MAX) {
        $erreurs['email'] = "L'adresse mail est invalide.";
    } elseif (valeurDejaPrise($pdo, 'email', $email)) {
        $erreurs['email'] = 'Cette adresse mail est déjà utilisée.';
    }

    if (strlen($motDePasse) < MOT_DE_PASSE_MIN) {
        $erreurs['password'] = 'Le mot de passe doit contenir au moins ' . MOT_DE_PASSE_MIN . ' caractères.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs['confirm'] = 'Les mots de passe ne correspondent pas.';
    }

    return $erreurs;
}

/**
 * Indique si un pseudo ou un email est déjà utilisé par un autre compte.
 * $colonne vient toujours du code ('pseudo' ou 'email'), jamais de l'utilisateur :
 * on peut donc l'écrire dans le SQL sans risque.
 */
function valeurDejaPrise(PDO $pdo, string $colonne, string $valeur): bool
{
    $requete = $pdo->prepare("SELECT 1 FROM user WHERE $colonne = ?");
    $requete->execute([$valeur]);
    return (bool) $requete->fetchColumn();
}

/**
 * Crée un compte avec le rôle « utilisateur » (seul un admin peut ensuite le promouvoir).
 * password_hash() transforme le mot de passe en empreinte : il n'est jamais stocké en clair,
 * même quelqu'un qui lit la base ne peut pas le retrouver.
 */
function creerUtilisateur(PDO $pdo, string $pseudo, string $email, string $motDePasse): void
{
    $pdo->prepare('INSERT INTO user (pseudo, email, password, role) VALUES (?, ?, ?, ?)')
        ->execute([$pseudo, $email, password_hash($motDePasse, PASSWORD_DEFAULT), ROLE_UTILISATEUR]);
}

/**
 * Tous les comptes avec leur nombre de critiques, pour l'espace admin.
 * Tri par rôle décroissant : admins, puis critiques, utilisateurs et enfin bannis.
 */
function listerUtilisateurs(PDO $pdo): array
{
    return $pdo->query(
        'SELECT u.id_user, u.pseudo, u.email, u.role, COUNT(c.id_critique) AS nb_critiques
           FROM user u
           LEFT JOIN critique c ON c.id_user = u.id_user
          GROUP BY u.id_user
          ORDER BY u.role DESC, u.id_user DESC'
    )->fetchAll();
}

/**
 * Change le rôle d'un compte (0 = banni, 1 = utilisateur, 2 = critique, 3 = admin).
 */
function changerRole(PDO $pdo, int $idUser, int $role): void
{
    $pdo->prepare('UPDATE user SET role = ? WHERE id_user = ?')->execute([$role, $idUser]);
}

/**
 * Supprime un compte. Ses critiques, likes et commentaires partent avec lui (ON DELETE CASCADE).
 */
function supprimerUtilisateur(PDO $pdo, int $idUser): void
{
    $pdo->prepare('DELETE FROM user WHERE id_user = ?')->execute([$idUser]);
}

/**
 * Nombre total de comptes (statistiques).
 */
function compterUtilisateurs(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();
}
