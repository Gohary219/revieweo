<?php
/**
 * modeles/like.php — MODÈLE des « j'aime » (table liker)
 *
 * Rôle dans le MVC : toutes les requêtes SQL sur les likes sont ici.
 * Règle de gestion : un utilisateur ne peut aimer une critique qu'une seule fois ;
 * un deuxième clic retire son like.
 * Origine : bonus « likes en AJAX » de David MOUPAYA LAFOUMOU (api/like_critique.php),
 * et bouton « J'aime » de la page de détail d'Ethan ROUSSEAU-FILIPPINI.
 */

/**
 * Indique si l'utilisateur aime déjà cette critique.
 */
function aDejaLike(PDO $pdo, int $idUser, int $idCritique): bool
{
    $requete = $pdo->prepare('SELECT 1 FROM liker WHERE id_user = ? AND id_critique = ?');
    $requete->execute([$idUser, $idCritique]);
    return (bool) $requete->fetchColumn();
}

/**
 * Ajoute le like s'il n'existe pas, le retire sinon.
 * Renvoie true si la critique est maintenant aimée, false si le like vient d'être retiré.
 * Utilisée par le bouton AJAX ET par le formulaire de secours (navigateur sans JavaScript).
 */
function basculerLike(PDO $pdo, int $idUser, int $idCritique): bool
{
    if (aDejaLike($pdo, $idUser, $idCritique)) {
        $pdo->prepare('DELETE FROM liker WHERE id_user = ? AND id_critique = ?')->execute([$idUser, $idCritique]);
        return false;
    }

    $pdo->prepare('INSERT INTO liker (id_user, id_critique) VALUES (?, ?)')->execute([$idUser, $idCritique]);
    return true;
}

/**
 * Nombre de likes d'une critique.
 */
function compterLikesCritique(PDO $pdo, int $idCritique): int
{
    $requete = $pdo->prepare('SELECT COUNT(*) FROM liker WHERE id_critique = ?');
    $requete->execute([$idCritique]);
    return (int) $requete->fetchColumn();
}

/**
 * Nombre total de likes sur le site (statistiques de l'accueil).
 */
function compterTousLikes(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM liker')->fetchColumn();
}
