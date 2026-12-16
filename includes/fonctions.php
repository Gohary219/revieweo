<?php
/**
 * includes/fonctions.php — Petites fonctions utilitaires
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * - e()               : sécurise un texte avant de l'afficher (anti-XSS)
 * - ajouterFlash()    : prépare un message à afficher sur la PROCHAINE page
 * - recupererFlashs() : récupère les messages préparés, puis les efface
 *
 * Un "message flash" est stocké dans la session, affiché une seule fois, puis supprimé.
 * C'est utile après une redirection : par exemple, inscription.php enregistre
 * "Inscription réussie" puis redirige vers connexion.php, qui l'affiche.
 * Le type correspond à une classe CSS : "msg ok" (vert) ou "msg err" (rouge).
 *
 * [Intégration] Code inchangé, seuls les commentaires ont été ajoutés.
 */

/**
 * Échappe les caractères spéciaux HTML (<, >, ", ', &).
 * Exemple : e('<script>') affiche le texte "<script>" au lieu d'exécuter du JavaScript.
 */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

/**
 * Ajoute un message flash. Exemple : ajouterFlash("msg ok", "Commentaire ajouté.");
 */
function ajouterFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Renvoie tous les messages flash en attente, et les retire de la session
 * (ils ne s'afficheront donc qu'une seule fois).
 */
function recupererFlashs(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}
