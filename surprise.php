<?php
/**
 * surprise.php — Bouton « Surprends-moi »
 * Auteur : Enayatullah GOHARY (chef de projet)
 *
 * Choisit une critique au hasard (ORDER BY RAND()) et redirige vers sa page.
 * Accessible à tous, même sans être connecté.
 */
require_once __DIR__ . '/includes/db.php';

$id = $pdo->query('SELECT id_critique FROM critique ORDER BY RAND() LIMIT 1')->fetchColumn();

header('Location: ' . ($id ? 'critique.php?id=' . (int) $id : 'accueil.php'));
exit;
