<?php
/**
 * critique_supprimer.php
 * Rôle : permettre à un critique de supprimer SES PROPRES critiques.
 * Cette page n'affiche rien : elle reçoit un formulaire (POST), supprime, puis redirige.
 * Tables utilisées : critique (les liens dans critique_categorie et like
 * disparaissent automatiquement grâce au ON DELETE CASCADE du script SQL).
 */

require 'includes/auth.php';
require 'includes/db.php';

exigerRole(2); // réservé aux critiques (2) et aux admins (3)

// On n'accepte que la méthode POST : une suppression ne doit jamais se faire
// avec un simple lien (GET), car un lien peut être déclenché par erreur ou par un tiers.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // 405 = méthode non autorisée
    die('Méthode non autorisée.');
}

$id = (int) ($_POST['id'] ?? 0);

// "AND id_user = ?" : on ne peut supprimer QUE ses propres critiques,
// même si quelqu'un modifie l'id dans le formulaire.
$stmt = $pdo->prepare('DELETE FROM critique WHERE id = ? AND id_user = ?');
$stmt->execute([$id, userId()]);

// rowCount() = nombre de lignes supprimées : 0 signifie "pas à toi" ou "inexistante"
if ($stmt->rowCount() === 0) {
    http_response_code(403);
    die('Accès refusé : cette critique n\'existe pas ou ne t\'appartient pas.');
}

// Succès : retour vers l'espace du critique (le dashboard sera fait à l'étape suivante)
header('Location: dashboard.php?supprime=1');
exit;