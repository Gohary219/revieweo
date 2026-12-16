<?php
/**
 * api/like_critique.php — CONTRÔLEUR AJAX : aimer / ne plus aimer une critique (bonus)
 * Auteur : David MOUPAYA LAFOUMOU
 * Modèles : modeles/like.php, modeles/critique.php
 *
 * Appelé par asset/app.js quand on clique sur le bouton ❤, sans recharger la page.
 * Ici, la « vue » n'est pas du HTML mais du JSON, lu par le JavaScript :
 *   Requête : POST, corps JSON {"id_critique": 12}
 *   Réponse : {"success": true, "liked": true, "likes": 8}
 *             ou {"success": false, "message": "..."} en cas de refus
 * Règles de gestion : il faut être connecté, et un seul like par personne
 * (un deuxième clic retire le like).
 */

require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json');

/**
 * Envoie une réponse d'échec au JavaScript avec le bon code HTTP, puis s'arrête.
 */
function refuser(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

// Une action qui modifie la base n'est acceptée qu'en POST
if (!estEnvoiFormulaire()) {
    refuser(405, 'Méthode non autorisée.');
}

if (!estConnecte()) {
    refuser(401, 'Connectez-vous pour liker une critique.');
}

// Le JavaScript envoie du JSON : on le lit dans le corps brut de la requête (php://input)
$donnees = json_decode(file_get_contents('php://input'), true);
$idCritique = (int) ($donnees['id_critique'] ?? 0);

if (!critiqueExiste($pdo, $idCritique)) {
    refuser(404, 'Critique invalide.');
}

$aime = basculerLike($pdo, userId(), $idCritique);

echo json_encode([
    'success' => true,
    'liked'   => $aime,
    'likes'   => compterLikesCritique($pdo, $idCritique),
]);
