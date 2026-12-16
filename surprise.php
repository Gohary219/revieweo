<?php
/**
 * surprise.php — CONTRÔLEUR : bouton « Surprends-moi »
 * Auteur : Enayatullah GOHARY (chef de projet)
 *
 * Pas de vue : on tire une critique au hasard et on ouvre sa page.
 * Accessible à tous, même sans être connecté.
 */

require_once __DIR__ . '/includes/init.php';

$id = idCritiqueAuHasard($pdo);

rediriger($id !== null ? 'critique.php?id=' . $id : 'accueil.php');
