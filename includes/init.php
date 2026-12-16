<?php
/**
 * includes/init.php — Démarrage commun à toutes les pages
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * Chaque contrôleur (accueil.php, critique.php, admin/…) commence par une seule ligne :
 *   require_once __DIR__ . '/includes/init.php';
 * Ce fichier charge alors, dans l'ordre :
 *   1. la configuration (constantes) et la connexion à la base ($pdo) ;
 *   2. les petites fonctions d'affichage et les outils des contrôleurs ;
 *   3. les modèles (toutes les requêtes SQL) ;
 *   4. la session et les droits (auth.php en dernier : il a besoin du modèle utilisateur).
 *
 * Organisation MVC du projet :
 *   - MODÈLES     modeles/*.php  : lisent et écrivent dans la base, rien d'autre ;
 *   - VUES        vues/*.php     : uniquement le HTML affiché ;
 *   - CONTRÔLEURS pages à la racine, admin/ et api/ : vérifient les droits, lisent les
 *     formulaires, appellent les modèles puis choisissent la vue à afficher.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

require_once __DIR__ . '/fonctions.php';  // e(), messages flash
require_once __DIR__ . '/notes.php';      // afficherEtoiles()
require_once __DIR__ . '/design.php';     // pochette(), mentionNote(), initiale()
require_once __DIR__ . '/controleur.php'; // afficherVue(), rediriger(), afficherErreur()

require_once RACINE . '/modeles/utilisateur.php';
require_once RACINE . '/modeles/critique.php';
require_once RACINE . '/modeles/genre.php';
require_once RACINE . '/modeles/commentaire.php';
require_once RACINE . '/modeles/like.php';

require_once __DIR__ . '/auth.php';
