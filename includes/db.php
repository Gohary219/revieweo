<?php
/**
 * includes/db.php
 * Rôle : créer la connexion à la base de données MySQL avec PDO.
 * Ce fichier est inclus (require) dans toutes les pages qui ont besoin de la BDD.
 */

// Paramètres de connexion (valeurs par défaut de WAMP)
$host    = 'localhost';   // le serveur MySQL est sur notre machine
$dbname  = 'revieweo';    // nom de la base (à créer dans phpMyAdmin)
$user    = 'root';        // utilisateur par défaut de WAMP
$pass    = '';            // pas de mot de passe par défaut sur WAMP

try {
    // PDO = interface PHP pour parler à la base de données
    // charset=utf8mb4 : pour gérer correctement les accents et les emojis
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            // En cas d'erreur SQL, PDO lance une exception (plus facile à repérer)
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Les résultats sont renvoyés sous forme de tableaux associatifs
            // ex : $critique['titre'] au lieu de $critique[0]
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Si la connexion échoue, on arrête le site avec un message clair
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
