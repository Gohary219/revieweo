<?php
/**
 * modeles/commentaire.php — MODÈLE des commentaires (table commentaire)
 *
 * Rôle dans le MVC : toutes les requêtes SQL sur les commentaires sont ici.
 * Origine : bonus « commentaires » (table de Matthias BRUEY), affichage et ajout
 * sur la page de détail (Ethan ROUSSEAU-FILIPPINI), modération (David MOUPAYA LAFOUMOU).
 */

const COMMENTAIRE_MAX = 1000; // longueur maximale d'un commentaire, en caractères

/**
 * Les commentaires d'une critique, du plus ancien au plus récent (ordre de la discussion).
 */
function listerCommentairesDeCritique(PDO $pdo, int $idCritique): array
{
    $requete = $pdo->prepare(
        'SELECT m.contenu, m.date_creation, u.pseudo
           FROM commentaire m
           JOIN user u ON u.id_user = m.id_user
          WHERE m.id_critique = ?
          ORDER BY m.date_creation ASC'
    );
    $requete->execute([$idCritique]);
    return $requete->fetchAll();
}

/**
 * Vérifie un commentaire avant de l'enregistrer : renvoie un message d'erreur, ou null si tout va bien.
 */
function validerCommentaire(string $contenu): ?string
{
    if ($contenu === '') {
        return 'Le commentaire ne peut pas être vide.';
    }
    if (mb_strlen($contenu) > COMMENTAIRE_MAX) {
        return 'Le commentaire est trop long (' . COMMENTAIRE_MAX . ' caractères maximum).';
    }
    return null;
}

/**
 * Enregistre un commentaire, daté de maintenant.
 */
function ajouterCommentaire(PDO $pdo, string $contenu, int $idAuteur, int $idCritique): void
{
    $pdo->prepare(
        'INSERT INTO commentaire (contenu, date_creation, id_user, id_critique) VALUES (?, NOW(), ?, ?)'
    )->execute([$contenu, $idAuteur, $idCritique]);
}

/**
 * Tous les commentaires du site, les plus récents d'abord, pour la modération admin.
 */
function listerTousCommentaires(PDO $pdo): array
{
    return $pdo->query(
        'SELECT m.id_commentaire, m.contenu, m.date_creation, u.pseudo, c.titre AS titre_critique
           FROM commentaire m
           JOIN user u ON u.id_user = m.id_user
           JOIN critique c ON c.id_critique = m.id_critique
          ORDER BY m.date_creation DESC'
    )->fetchAll();
}

/**
 * Supprime un commentaire (modération par l'admin).
 */
function supprimerCommentaire(PDO $pdo, int $id): void
{
    $pdo->prepare('DELETE FROM commentaire WHERE id_commentaire = ?')->execute([$id]);
}

/**
 * Nombre total de commentaires (statistiques de l'admin).
 */
function compterCommentaires(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM commentaire')->fetchColumn();
}
