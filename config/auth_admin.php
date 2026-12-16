<?php
/**
 * config/auth_admin.php — Démarrage et protection de l'espace administrateur
 * Auteur : David MOUPAYA LAFOUMOU
 *
 * Première ligne de chaque contrôleur du dossier admin/ :
 *   require_once __DIR__ . '/../config/auth_admin.php';
 * Charge tout le site (includes/init.php : base, modèles, session), puis bloque
 * quiconque n'est pas administrateur (rôle 3) :
 *   - visiteur non connecté    -> redirection vers la page de connexion ;
 *   - connecté sans être admin -> erreur 403 « Accès refusé ».
 */

require_once __DIR__ . '/../includes/init.php';

exigerRole(ROLE_ADMIN);
