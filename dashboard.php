<?php
/**
 * dashboard.php — CONTRÔLEUR : tableau de bord du critique
 * Auteure : Meloïca MPEMBA
 * Vue : vues/dashboard.php — Modèle : modeles/critique.php
 *
 * Réservé aux critiques et aux admins. Affiche (cahier des charges 5.3) des statistiques
 * (nombre de critiques, note moyenne donnée, likes reçus) et la liste de SES critiques
 * avec les actions Voir / Modifier / Supprimer.
 */

require_once __DIR__ . '/includes/init.php';

exigerRole(ROLE_CRITIQUE);

$critiques = listerCritiquesDeAuteur($pdo, userId());
$nbCritiques = count($critiques);

afficherVue('dashboard', [
    'titrePage'   => 'Mon tableau de bord',
    'critiques'   => $critiques,
    'nbCritiques' => $nbCritiques,
    // Statistiques calculées à partir de la liste déjà chargée : pas besoin d'autre requête.
    // array_column() extrait une colonne de toutes les lignes, array_sum() l'additionne.
    'totalLikes'  => array_sum(array_column($critiques, 'nb_likes')),
    'noteMoyenne' => $nbCritiques > 0
        ? round(array_sum(array_column($critiques, 'note')) / $nbCritiques, 1)
        : null, // pas de moyenne sans critique
]);
