<?php
/**
 * includes/config.php
 * Configuration générale du site REVIEWEO.
 * Ce fichier ne fait que définir des constantes : il ne démarre pas la session
 * et ne se connecte pas à la base (voir includes/db.php et includes/auth.php).
 *
 * Responsable : Enayatullah GOHARY (chef de projet)
 */

// ---------------------------------------------------------------
// Base de données (valeurs par défaut de WampServer)
// ---------------------------------------------------------------
const DB_HOTE         = 'localhost';
const DB_PORT         = 3306;
const DB_NOM          = 'revieweo';
const DB_UTILISATEUR  = 'root';
const DB_MOT_DE_PASSE = '';

// true pendant le développement : affiche le détail des erreurs de connexion.
// À passer à false avant la mise en ligne.
const MODE_DEBUG = true;

// ---------------------------------------------------------------
// Rôles (cahier des charges, section 4)
// Chaque rôle a accès aux fonctionnalités des rôles inférieurs.
// ROLE_BANNI (0) : compte bloqué par l'administrateur (voir admin/utilisateurs.php),
// la personne ne peut plus se connecter.
// ---------------------------------------------------------------
const ROLE_BANNI       = 0;
const ROLE_UTILISATEUR = 1;
const ROLE_CRITIQUE    = 2;
const ROLE_ADMIN       = 3;

// RACINE : dossier du projet sur le disque, pour inclure les fichiers (vues, modèles)
// avec un chemin complet, quel que soit le dossier de la page qui les demande.
const RACINE = __DIR__ . '/..';

// ---------------------------------------------------------------
// BASE_URL : chemin du site dans l'URL, ex. "/revieweo".
// Calculé automatiquement à partir de l'emplacement du projet, pour que le site
// fonctionne chez chaque membre de l'équipe, quel que soit son dossier dans www/.
// ---------------------------------------------------------------
if (!defined('BASE_URL')) {
    $racineProjet = str_replace('\\', '/', (string) realpath(dirname(__DIR__)));
    $racineServeur = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));

    if ($racineServeur !== '' && stripos($racineProjet, $racineServeur) === 0) {
        define('BASE_URL', rtrim(substr($racineProjet, strlen($racineServeur)), '/'));
    } else {
        define('BASE_URL', '/revieweo'); // valeur de secours (ex. exécution en ligne de commande)
    }
    unset($racineProjet, $racineServeur);
}
