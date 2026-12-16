<?php
/**
 * includes/db.php — Connexion unique à la base de données MySQL (PDO)
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * Crée la variable $pdo, utilisée par tous les modèles (dossier modeles/).
 * Une seule connexion pour tout le site : les identifiants ne sont écrits qu'à un
 * endroit (includes/config.php), il suffit de les changer là pour tout le projet.
 */

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOTE . ';port=' . DB_PORT . ';dbname=' . DB_NOM . ';charset=utf8mb4',
        DB_UTILISATEUR,
        DB_MOT_DE_PASSE,
        [
            // Une erreur SQL lance une exception au lieu de passer inaperçue
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Les lignes arrivent sous forme de tableaux associatifs : $ligne['titre']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Base injoignable (MySQL arrêté, mauvais identifiants…) : message simple pour le visiteur,
    // détail technique seulement en mode développement (il peut révéler la configuration).
    http_response_code(500);
    echo '<p>Le site est momentanément indisponible. Merci de réessayer plus tard.</p>';
    if (MODE_DEBUG) {
        echo '<p><small>Détail : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small></p>';
    }
    exit;
}
