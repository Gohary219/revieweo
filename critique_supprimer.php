<?php
/**
 * critique_supprimer.php — Supprimer une critique
 * Auteure : Meloïca MPEMBA
 *
 * Rôle : permettre à un critique de supprimer SES PROPRES critiques.
 * Cette page n'affiche rien : elle reçoit un formulaire (POST), supprime, puis redirige.
 * Tables utilisées : critique (les liens dans appartenir, liker et commentaire
 * disparaissent automatiquement grâce au ON DELETE CASCADE du script SQL).
 *
 * [Intégration] Modifications du chef de projet :
 *  - colonne adaptée au script SQL commun : critique.id -> critique.id_critique ;
 *  - l'administrateur peut supprimer N'IMPORTE QUELLE critique (cahier des charges 5.4) ;
 *  - require_once + constante ROLE_CRITIQUE au lieu du chiffre 2.
 */

require_once __DIR__ . '/includes/auth.php'; // session + connexion PDO ($pdo) + fonctions de protection

exigerRole(ROLE_CRITIQUE); // réservé aux critiques (2) et aux admins (3)

// On n'accepte que la méthode POST : une suppression ne doit jamais se faire
// avec un simple lien (GET), car un lien peut être déclenché par erreur ou par un tiers.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // 405 = méthode non autorisée
    die('Méthode non autorisée.');
}

$id = (int) ($_POST['id'] ?? 0);

if (estAdmin()) {
    // L'admin peut supprimer n'importe quelle critique (modération)
    $stmt = $pdo->prepare('DELETE FROM critique WHERE id_critique = ?');
    $stmt->execute([$id]);
} else {
    // "AND id_user = ?" : on ne peut supprimer QUE ses propres critiques,
    // même si quelqu'un modifie l'id dans le formulaire.
    $stmt = $pdo->prepare('DELETE FROM critique WHERE id_critique = ? AND id_user = ?');
    $stmt->execute([$id, userId()]);
}

// rowCount() = nombre de lignes supprimées : 0 signifie "pas à toi" ou "inexistante"
if ($stmt->rowCount() === 0) {
    http_response_code(403);
    die('Accès refusé : cette critique n\'existe pas ou ne t\'appartient pas.');
}

// Succès : retour vers le tableau de bord du critique
header('Location: dashboard.php?supprime=1');
exit;
