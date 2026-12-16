<?php
/**
 * api/like_critique.php — Like / unlike d'une critique en AJAX (bonus)
 * Auteur : David MOUPAYA LAFOUMOU
 *
 * Appelé par asset/app.js quand on clique sur le bouton ❤ (sans recharger la page).
 *   Requête  : POST, corps JSON {"id_critique": 12}
 *   Réponse  : JSON {"success": true, "liked": true, "likes": 8}
 *              ou   {"success": false, "message": "..."} en cas d'erreur
 * Règles de gestion : il faut être connecté, et on ne peut liker qu'une fois
 * (un 2e clic retire le like).
 *
 * [Intégration] Modifications du chef de projet :
 *  - includes/auth.php remplace session_start() + config/db.php (session commune) ;
 *  - l'utilisateur vient de userId() ;
 *  - on n'accepte que la méthode POST ;
 *  - on vérifie que la critique existe (sinon la base renvoyait une erreur).
 */

require_once __DIR__ . '/../includes/auth.php'; // session + connexion BDD ($pdo)

header('Content-Type: application/json');

// 0. Seule la méthode POST est acceptée (une action qui modifie la base)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// 1. Vérifier que l'utilisateur est connecté
if (!estConnecte()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Connectez-vous pour liker une critique.']);
    exit;
}

// 2. Récupérer l'ID de la critique envoyé par JavaScript (JSON)
$data = json_decode(file_get_contents('php://input'), true);
$idCritique = (int)($data['id_critique'] ?? 0);
$idUser = userId();

// [Intégration] la critique doit exister
$existe = $pdo->prepare("SELECT 1 FROM critique WHERE id_critique = ?");
$existe->execute([$idCritique]);

if ($idCritique <= 0 || !$existe->fetchColumn()) {
    echo json_encode(['success' => false, 'message' => 'Critique invalide.']);
    exit;
}

// 3. Vérifier si l'utilisateur a déjà liké cette critique
$stmt = $pdo->prepare("SELECT 1 FROM liker WHERE id_user = :user AND id_critique = :critique");
$stmt->execute(['user' => $idUser, 'critique' => $idCritique]);
$dejaLike = $stmt->fetch();

if ($dejaLike) {
    // Retirer le like
    $del = $pdo->prepare("DELETE FROM liker WHERE id_user = :user AND id_critique = :critique");
    $del->execute(['user' => $idUser, 'critique' => $idCritique]);
    $liked = false;
} else {
    // Ajouter le like
    $ins = $pdo->prepare("INSERT INTO liker (id_user, id_critique) VALUES (:user, :critique)");
    $ins->execute(['user' => $idUser, 'critique' => $idCritique]);
    $liked = true;
}

// 4. Compter le nouveau total de likes
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM liker WHERE id_critique = :critique");
$countStmt->execute(['critique' => $idCritique]);
$totalLikes = (int)$countStmt->fetchColumn();

echo json_encode([
    'success' => true,
    'liked'   => $liked,
    'likes'   => $totalLikes
]);
