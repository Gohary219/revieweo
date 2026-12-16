<?php
/**
 * includes/db.php
 * Connexion unique à la base de données MySQL avec PDO.
 * Après l'inclusion de ce fichier, la variable $pdo est disponible.
 *
 *   require_once __DIR__ . '/includes/db.php';
 *
 * Responsable : Enayatullah GOHARY (chef de projet)
 */

require_once __DIR__ . '/config.php';

// Si la connexion existe déjà (fichier inclus deux fois), on ne la recrée pas.
if (isset($pdo) && $pdo instanceof PDO) {
    return;
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOTE . ';port=' . DB_PORT . ';dbname=' . DB_NOM . ';charset=utf8mb4',
        DB_UTILISATEUR,
        DB_MOT_DE_PASSE,
        [
            // En cas d'erreur SQL, PDO lance une exception
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Résultats sous forme de tableaux associatifs : $ligne['titre']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo '<p>Le site est momentanément indisponible. Merci de réessayer plus tard.</p>';
    if (MODE_DEBUG) {
        echo '<p><small>Détail : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small></p>';
    }
    exit;
}
