<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

// 1. Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user']['id_user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Connectez-vous pour liker une critique.']);
    exit;
}

// 2. Récupérer l'ID de la critique envoyé par JavaScript (JSON)
$data = json_decode(file_get_contents('php://input'), true);
$idCritique = (int)($data['id_critique'] ?? 0);
$idUser = (int)$_SESSION['user']['id_user'];

if ($idCritique <= 0) {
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