<?php
/**
 * includes/controleur.php — Outils communs à tous les contrôleurs
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * - afficherVue()    : affiche une vue du dossier vues/ dans le gabarit du site ou de l'admin ;
 * - afficherErreur() : arrête la page avec un code d'erreur (403, 404…) et un message ;
 * - rediriger()      : envoie le navigateur vers une autre page ;
 * - estEnvoiFormulaire() : indique si la page reçoit un formulaire (méthode POST).
 */

/**
 * Affiche une page complète : en-tête, puis la vue demandée, puis pied de page.
 *
 * Les données passées dans $donnees deviennent des variables dans la vue :
 *   afficherVue('accueil', ['critiques' => $liste]);  ->  la vue utilise $critiques
 * C'est extract() qui fait cette transformation. La vue ne voit donc que ce que le
 * contrôleur lui donne : elle n'a pas besoin d'aller chercher quoi que ce soit en base.
 *
 * @param string $vue      chemin de la vue dans vues/, sans « .php » (ex. 'admin/genres')
 * @param array  $donnees  variables à donner à la vue ; 'titrePage' sert aussi à l'onglet
 * @param string $gabarit  'site' (pages publiques) ou 'admin' (espace administrateur)
 */
function afficherVue(string $vue, array $donnees = [], string $gabarit = 'site'): void
{
    extract($donnees);
    $suffixe = $gabarit === 'admin' ? '_admin' : '';

    require RACINE . '/vues/gabarit/entete' . $suffixe . '.php';
    require RACINE . '/vues/' . $vue . '.php';
    require RACINE . '/vues/gabarit/pied' . $suffixe . '.php';
}

/**
 * Arrête la page avec un code HTTP d'erreur et un message lisible, dans le design du site.
 * Le code compte pour le navigateur et les moteurs de recherche (403 = accès refusé,
 * 404 = introuvable, 405 = méthode non autorisée). « never » : la fonction ne revient jamais.
 */
function afficherErreur(int $code, string $message): never
{
    http_response_code($code);
    afficherVue('erreur', ['titrePage' => 'Oups', 'message' => $message]);
    exit;
}

/**
 * Redirige vers une page du site, puis arrête le script.
 * Le exit est indispensable : sans lui, PHP continuerait d'exécuter la suite de la page.
 * Exemple : rediriger('critique.php?id=12');
 */
function rediriger(string $page): never
{
    header('Location: ' . BASE_URL . '/' . ltrim($page, '/'));
    exit;
}

/**
 * true si la page reçoit un formulaire envoyé en POST.
 * Toute action qui modifie la base passe par POST, jamais par un simple lien (GET) :
 * un lien peut être ouvert par erreur, par un robot, ou caché dans une image par un tiers.
 */
function estEnvoiFormulaire(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
