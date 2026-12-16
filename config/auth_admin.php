<?php
/**
 * config/auth_admin.php — Protection de l'espace administrateur
 * Auteur : David MOUPAYA LAFOUMOU
 *
 * À inclure en PREMIÈRE ligne de chaque page du dossier admin/.
 * Si la personne n'est pas administratrice (rôle 3), la page s'arrête :
 *   - visiteur non connecté -> redirection vers la page de connexion ;
 *   - connecté sans être admin -> erreur 403 « Accès refusé ».
 *
 * [Intégration] Modifications du chef de projet :
 *  - la vérification passe par includes/auth.php (session commune à tout le site).
 *    Avant, ce fichier lisait $_SESSION['user'] directement, mais la connexion ne
 *    remplissait pas encore ce format : l'admin était refusé même avec le bon rôle ;
 *  - correction du commentaire : l'administrateur est le rôle 3 (et non 1).
 *  - ce fichier charge aussi la connexion à la base ($pdo) via auth.php.
 */

require_once __DIR__ . '/../includes/auth.php';

exigerRole(ROLE_ADMIN); // 3 = administrateur
