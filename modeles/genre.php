<?php
/**
 * modeles/genre.php — MODÈLE des genres musicaux (table categorie)
 *
 * Rôle dans le MVC : toutes les requêtes SQL sur les genres sont ici.
 * Dans la base, un genre s'appelle une « catégorie » ; une critique peut avoir
 * plusieurs genres grâce à la table de liaison appartenir.
 * Origine : gestion des genres par l'admin, David MOUPAYA LAFOUMOU.
 */

const GENRE_MAX = 50; // longueur de la colonne categorie.nom

/**
 * Tous les genres par ordre alphabétique (filtres de l'accueil, cases à cocher du formulaire).
 */
function listerGenres(PDO $pdo): array
{
    return $pdo->query('SELECT id_categorie, nom FROM categorie ORDER BY nom')->fetchAll();
}

/**
 * Les ids des genres d'une critique, pour pré-cocher les cases du formulaire de modification.
 */
function idsGenresDeCritique(PDO $pdo, int $idCritique): array
{
    $requete = $pdo->prepare('SELECT id_categorie FROM appartenir WHERE id_critique = ?');
    $requete->execute([$idCritique]);
    return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
}

/**
 * Tous les genres avec le nombre de critiques qui les utilisent (page admin).
 */
function listerGenresAvecNombre(PDO $pdo): array
{
    return $pdo->query(
        'SELECT c.id_categorie, c.nom, COUNT(a.id_critique) AS nb_critiques
           FROM categorie c
           LEFT JOIN appartenir a ON a.id_categorie = c.id_categorie
          GROUP BY c.id_categorie
          ORDER BY c.nom'
    )->fetchAll();
}

/**
 * Ajoute un genre. Lance une PDOException si le nom existe déjà (colonne UNIQUE) :
 * le contrôleur l'attrape pour afficher « Ce genre existe déjà ».
 */
function ajouterGenre(PDO $pdo, string $nom): void
{
    $pdo->prepare('INSERT INTO categorie (nom) VALUES (?)')->execute([$nom]);
}

/**
 * Renomme un genre (même remarque : erreur si le nouveau nom est déjà pris).
 */
function renommerGenre(PDO $pdo, int $id, string $nom): void
{
    $pdo->prepare('UPDATE categorie SET nom = ? WHERE id_categorie = ?')->execute([$nom, $id]);
}

/**
 * Supprime un genre. Les critiques restent : seuls leurs liens vers ce genre disparaissent.
 */
function supprimerGenre(PDO $pdo, int $id): void
{
    $pdo->prepare('DELETE FROM categorie WHERE id_categorie = ?')->execute([$id]);
}

/**
 * Nombre total de genres (statistiques de l'admin).
 */
function compterGenres(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM categorie')->fetchColumn();
}
