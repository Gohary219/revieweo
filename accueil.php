<?php
/**
 * accueil.php — CONTRÔLEUR : page d'accueil, liste de toutes les critiques
 * Auteurs : Ethan ROUSSEAU-FILIPPINI (liste, filtre par catégorie)
 *           David MOUPAYA LAFOUMOU (barre de filtres JavaScript, likes en AJAX)
 * Vue : vues/accueil.php — Modèles : critique, genre, utilisateur, like
 *
 * Visible sans être connecté (cahier des charges 5.1 : un visiteur voit la liste des critiques).
 * Deux façons de filtrer :
 *   1. les boutons de genre en haut : filtre côté serveur (?categorie=ID dans l'adresse) ;
 *   2. la barre recherche / genre / note / tri : filtre instantané en JavaScript, sans
 *      recharger la page (asset/app.js lit les attributs data-* de chaque carte).
 */

require_once __DIR__ . '/includes/init.php';

// ?categorie=ID : FILTER_VALIDATE_INT refuse tout ce qui n'est pas un nombre entier
$categorieActive = filter_input(INPUT_GET, 'categorie', FILTER_VALIDATE_INT) ?: null;

afficherVue('accueil', [
    'titrePage'       => 'Critiques',
    'categories'      => listerGenres($pdo),
    'categorieActive' => $categorieActive,
    // userId() vaut 0 pour un visiteur : aucune critique n'apparaît alors comme « aimée »
    'critiques'       => listerCritiques($pdo, userId(), $categorieActive),
    // Chiffres de la bannière
    'stats'           => [
        'critiques' => compterCritiques($pdo),
        'membres'   => compterUtilisateurs($pdo),
        'likes'     => compterTousLikes($pdo),
    ],
]);
