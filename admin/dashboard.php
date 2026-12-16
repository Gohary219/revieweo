<?php
/**
 * admin/dashboard.php — CONTRÔLEUR : tableau de bord de l'administrateur
 * Auteur : David MOUPAYA LAFOUMOU
 * Vue : vues/admin/dashboard.php — Modèles : utilisateur, critique, genre, commentaire
 *
 * Affiche les chiffres globaux du site, avec un raccourci vers chaque page de gestion.
 */

require_once __DIR__ . '/../config/auth_admin.php';

afficherVue('admin/dashboard', [
    'titrePage'    => 'Tableau de bord',
    'nbCritiques'  => compterCritiques($pdo),
    'nbUsers'      => compterUtilisateurs($pdo),
    'nbGenres'     => compterGenres($pdo),
    'nbComments'   => compterCommentaires($pdo),
], 'admin');
