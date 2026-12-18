<?php
/**
 * modeles/critique.php — MODÈLE des critiques (table critique + liaison appartenir)
 *
 * Rôle dans le MVC : c'est le seul endroit du site qui écrit du SQL sur les critiques.
 * Les contrôleurs (accueil.php, critique.php, dashboard.php, admin/critiques.php…)
 * appellent ces fonctions au lieu d'écrire leurs propres requêtes : si la table change,
 * on ne corrige qu'ici.
 *
 * Origine des requêtes :
 *   - liste et détail : Ethan ROUSSEAU-FILIPPINI (accueil, page de détail) ;
 *   - publier / modifier / supprimer, tableau de bord : Meloïca MPEMBA ;
 *   - liste admin, épinglage : David MOUPAYA LAFOUMOU.
 *
 * Toutes les requêtes sont préparées (marqueurs ?) : les valeurs envoyées par
 * l'utilisateur ne sont jamais collées dans le SQL, ce qui empêche les injections SQL.
 *
 * Paramètre $idAuteur des fonctions de gestion :
 *   - un nombre : la critique doit appartenir à cet utilisateur (cas d'un critique) ;
 *   - null      : aucune restriction (cas de l'administrateur, qui gère tout le site).
 */

const TITRE_MAX   = 50;  // longueur de la colonne critique.titre (revieweo.sql)
const ALBUM_MAX   = 100; // longueur de la colonne critique.album
const ARTISTE_MAX = 100; // longueur de la colonne critique.artiste

/**
 * Sous-requête qui regroupe les genres d'une critique dans un seul texte : "Jazz, Rock".
 * Réutilisée par plusieurs requêtes ci-dessous ; l'alias de la critique doit être "c".
 */
const SQL_GENRES_DE_LA_CRITIQUE = "(SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR ', ')
                                      FROM appartenir a
                                      JOIN categorie cat ON cat.id_categorie = a.id_categorie
                                     WHERE a.id_critique = c.id_critique)";

/**
 * Toutes les critiques pour la page d'accueil : les épinglées d'abord, puis les plus récentes.
 * Une seule requête ramène aussi, pour chaque critique, son nombre de likes, son nombre de
 * commentaires et ses genres (sous-requêtes) : c'est plus rapide qu'une requête par carte.
 *
 * @param int      $idLecteur   utilisateur connecté (0 pour un visiteur) : sert à calculer
 *                              "a_like", pour colorer le bouton ❤ des critiques déjà aimées
 * @param int|null $idCategorie si donné, ne garde que les critiques de ce genre
 */
function listerCritiques(PDO $pdo, int $idLecteur, ?int $idCategorie = null): array
{
    $sql = "SELECT c.id_critique, c.titre, c.album, c.artiste, c.contenu, c.note,
                   c.date_creation, c.epingle, u.pseudo,
                   (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes,
                   (SELECT COUNT(*) FROM liker l
                     WHERE l.id_critique = c.id_critique AND l.id_user = ?) AS a_like,
                   (SELECT COUNT(*) FROM commentaire m WHERE m.id_critique = c.id_critique) AS nb_commentaires,
                   " . SQL_GENRES_DE_LA_CRITIQUE . " AS categories
              FROM critique c
              JOIN user u ON u.id_user = c.id_user";
    $params = [$idLecteur];

    if ($idCategorie !== null) {
        $sql .= " WHERE EXISTS (SELECT 1 FROM appartenir a
                                 WHERE a.id_critique = c.id_critique AND a.id_categorie = ?)";
        $params[] = $idCategorie;
    }

    $sql .= " ORDER BY c.epingle DESC, c.date_creation DESC";

    $requete = $pdo->prepare($sql);
    $requete->execute($params);
    return $requete->fetchAll();
}

/**
 * Une critique complète pour sa page de détail (avec auteur, likes et genres).
 * Renvoie false si elle n'existe pas.
 */
function trouverCritique(PDO $pdo, int $id): array|false
{
    $requete = $pdo->prepare(
        "SELECT c.id_critique, c.titre, c.album, c.artiste, c.contenu, c.note,
                c.date_creation, c.epingle, c.id_user, u.pseudo,
                (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes,
                " . SQL_GENRES_DE_LA_CRITIQUE . " AS categories
           FROM critique c
           JOIN user u ON u.id_user = c.id_user
          WHERE c.id_critique = ?"
    );
    $requete->execute([$id]);
    return $requete->fetch();
}

/**
 * La critique à modifier, seulement si l'utilisateur a le droit de la gérer.
 * Pour un critique, "AND id_user = ?" garantit qu'il ne charge que SES critiques,
 * même s'il change l'id dans l'adresse. Renvoie false sinon.
 */
function trouverCritiqueAGerer(PDO $pdo, int $id, ?int $idAuteur): array|false
{
    $sql = 'SELECT * FROM critique WHERE id_critique = ?';
    $params = [$id];

    if ($idAuteur !== null) {
        $sql .= ' AND id_user = ?';
        $params[] = $idAuteur;
    }

    $requete = $pdo->prepare($sql);
    $requete->execute($params);
    return $requete->fetch();
}

/**
 * Indique si une critique existe (utilisé avant d'enregistrer un like).
 */
function critiqueExiste(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare('SELECT 1 FROM critique WHERE id_critique = ?');
    $requete->execute([$id]);
    return (bool) $requete->fetchColumn();
}

/**
 * Id d'une critique tirée au hasard (bouton « Surprends-moi »), ou null si la base est vide.
 */
function idCritiqueAuHasard(PDO $pdo): ?int
{
    $id = $pdo->query('SELECT id_critique FROM critique ORDER BY RAND() LIMIT 1')->fetchColumn();
    return $id ? (int) $id : null;
}

/**
 * Nettoie les champs du formulaire de critique ($_POST) : espaces retirés,
 * note convertie en nombre, genres convertis en liste de nombres sans doublon.
 * Utilisée par la publication ET par la modification, pour qu'elles se comportent pareil.
 */
function lireSaisieCritique(array $saisie): array
{
    return [
        'titre'   => trim($saisie['titre'] ?? ''),
        'album'   => trim($saisie['album'] ?? ''),
        'artiste' => trim($saisie['artiste'] ?? ''),
        'contenu' => trim($saisie['contenu'] ?? ''),
        'note'    => (int) ($saisie['note'] ?? 0),
        'genres'  => array_values(array_unique(array_map('intval', (array) ($saisie['genres'] ?? [])))),
    ];
}

/**
 * Vérifie une critique avant de l'enregistrer et renvoie la liste des erreurs
 * (tableau vide = tout est bon). Le navigateur vérifie aussi certains champs, mais
 * on ne lui fait jamais confiance : ces règles sont la vraie protection.
 * Les longueurs maximales sont celles des colonnes de la base : au-delà, MySQL refuserait.
 */
function validerCritique(array $critique): array
{
    $erreurs = [];

    if ($critique['titre'] === '' || $critique['album'] === '' || $critique['artiste'] === '') {
        $erreurs[] = "Le titre, l'album et l'artiste sont obligatoires.";
    }
    if (mb_strlen($critique['titre']) > TITRE_MAX) {
        $erreurs[] = 'Le titre ne doit pas dépasser ' . TITRE_MAX . ' caractères.';
    }
    if (mb_strlen($critique['album']) > ALBUM_MAX || mb_strlen($critique['artiste']) > ARTISTE_MAX) {
        $erreurs[] = "Le nom de l'album et celui de l'artiste ne doivent pas dépasser " . ALBUM_MAX . ' caractères.';
    }
    if ($critique['contenu'] === '') {
        $erreurs[] = 'Le contenu de la critique est obligatoire.';
    }
    if ($critique['note'] < 1 || $critique['note'] > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }
    if (!$critique['genres']) {
        $erreurs[] = 'Choisis au moins un genre.';
    }

    return $erreurs;
}

/**
 * Enregistre une nouvelle critique et ses genres, puis renvoie son id.
 *
 * Transaction : la critique et ses liens de genres sont enregistrés ensemble.
 * Si une étape échoue, rollBack() annule tout : on n'a jamais de critique sans genre.
 * L'erreur est ensuite relancée pour que le contrôleur affiche un message.
 */
function creerCritique(PDO $pdo, array $critique, int $idAuteur): int
{
    $pdo->beginTransaction();
    try {
        // NOW() et pas CURDATE() : la colonne est un DATETIME, l'heure sert à trier
        // les critiques publiées le même jour.
        $requete = $pdo->prepare(
            'INSERT INTO critique (titre, album, artiste, contenu, note, date_creation, id_user)
             VALUES (?, ?, ?, ?, ?, NOW(), ?)'
        );
        $requete->execute([
            $critique['titre'], $critique['album'], $critique['artiste'],
            $critique['contenu'], $critique['note'], $idAuteur,
        ]);
        $id = (int) $pdo->lastInsertId(); // id que MySQL vient d'attribuer à la critique

        lierGenres($pdo, $id, $critique['genres']);
        $pdo->commit();
        return $id;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Met à jour une critique et remplace ses genres (même principe de transaction).
 * $idAuteur est remis dans le WHERE de l'UPDATE : double sécurité, en plus de la
 * vérification faite au chargement de la page.
 */
function modifierCritique(PDO $pdo, int $id, array $critique, ?int $idAuteur): void
{
    $sql = 'UPDATE critique SET titre = ?, album = ?, artiste = ?, contenu = ?, note = ?
             WHERE id_critique = ?';
    $params = [
        $critique['titre'], $critique['album'], $critique['artiste'],
        $critique['contenu'], $critique['note'], $id,
    ];
    if ($idAuteur !== null) {
        $sql .= ' AND id_user = ?';
        $params[] = $idAuteur;
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare($sql)->execute($params);

        // Genres : on efface les anciens liens puis on enregistre ceux qui sont cochés
        $pdo->prepare('DELETE FROM appartenir WHERE id_critique = ?')->execute([$id]);
        lierGenres($pdo, $id, $critique['genres']);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Crée une ligne dans la table de liaison appartenir pour chaque genre choisi.
 * (Fonction interne au modèle, appelée par creerCritique() et modifierCritique().)
 */
function lierGenres(PDO $pdo, int $idCritique, array $idsGenres): void
{
    $requete = $pdo->prepare('INSERT INTO appartenir (id_critique, id_categorie) VALUES (?, ?)');
    foreach ($idsGenres as $idGenre) {
        $requete->execute([$idCritique, $idGenre]);
    }
}

/**
 * Supprime une critique. Renvoie false si rien n'a été supprimé
 * (critique inexistante, ou qui n'appartient pas à $idAuteur).
 * Ses genres, likes et commentaires disparaissent automatiquement grâce aux
 * ON DELETE CASCADE du script SQL.
 */
function supprimerCritique(PDO $pdo, int $id, ?int $idAuteur): bool
{
    $sql = 'DELETE FROM critique WHERE id_critique = ?';
    $params = [$id];
    if ($idAuteur !== null) {
        $sql .= ' AND id_user = ?';
        $params[] = $idAuteur;
    }

    $requete = $pdo->prepare($sql);
    $requete->execute($params);
    return $requete->rowCount() > 0; // rowCount() = nombre de lignes supprimées
}

/**
 * Les critiques d'un auteur, pour son tableau de bord (les plus récentes d'abord).
 */
function listerCritiquesDeAuteur(PDO $pdo, int $idAuteur): array
{
    $requete = $pdo->prepare(
        "SELECT c.id_critique, c.titre, c.album, c.artiste, c.note, c.date_creation, c.epingle,
                (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes,
                " . SQL_GENRES_DE_LA_CRITIQUE . " AS genres
           FROM critique c
          WHERE c.id_user = ?
          ORDER BY c.date_creation DESC, c.id_critique DESC"
    );
    $requete->execute([$idAuteur]);
    return $requete->fetchAll();
}

/**
 * Toutes les critiques pour l'espace admin, avec auteur, genres et likes.
 */
function listerCritiquesAdmin(PDO $pdo): array
{
    return $pdo->query(
        "SELECT c.id_critique, c.titre, c.album, c.artiste, c.note, c.epingle, u.pseudo,
                (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes,
                " . SQL_GENRES_DE_LA_CRITIQUE . " AS genres
           FROM critique c
           JOIN user u ON u.id_user = c.id_user
          ORDER BY c.epingle DESC, c.date_creation DESC"
    )->fetchAll();
}

/**
 * Épingle la critique si elle ne l'était pas, la désépingle sinon (NOT inverse la valeur).
 * Les critiques épinglées s'affichent en premier sur l'accueil (« Coup de cœur »).
 */
function basculerEpingle(PDO $pdo, int $id): void
{
    $pdo->prepare('UPDATE critique SET epingle = NOT epingle WHERE id_critique = ?')->execute([$id]);
}

/**
 * Nombre total de critiques (statistiques de l'accueil et de l'admin).
 */
function compterCritiques(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM critique')->fetchColumn();
}

/**
 * Noms de tous les artistes critiqués, sans doublon (utilisé par outils/recuperer_photos.php).
 */
function listerArtistes(PDO $pdo): array
{
    return $pdo->query('SELECT DISTINCT artiste FROM critique ORDER BY artiste')->fetchAll(PDO::FETCH_COLUMN);
}
