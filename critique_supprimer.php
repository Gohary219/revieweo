<?php
/**
 * critique_supprimer.php — CONTRÔLEUR : supprimer une critique
 * Auteure : Meloïca MPEMBA
 * Modèle : modeles/critique.php (pas de vue : on supprime puis on redirige)
 *
 * Un critique ne supprime que SES critiques, l'administrateur peut supprimer n'importe
 * laquelle (modération). Les genres, likes et commentaires de la critique disparaissent
 * avec elle (ON DELETE CASCADE dans revieweo.sql).
 */

require_once __DIR__ . '/includes/init.php';

exigerRole(ROLE_CRITIQUE);

// Uniquement en POST : une suppression ne doit jamais pouvoir se faire par un simple lien
if (!estEnvoiFormulaire()) {
    afficherErreur(405, 'Méthode non autorisée.');
}

if (!supprimerCritique($pdo, (int) ($_POST['id'] ?? 0), auteurImpose())) {
    afficherErreur(403, "Accès refusé : cette critique n'existe pas ou ne t'appartient pas.");
}

ajouterFlash('msg ok', 'La critique a bien été supprimée.');
rediriger('dashboard.php');
