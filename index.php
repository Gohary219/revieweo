<?php
/**
 * index.php — Point d'entrée du site
 * Auteur : Enayatullah GOHARY (chef de projet)
 *
 * Quand on ouvre http://localhost/revieweo/, le serveur cherche index.php :
 * on redirige simplement vers la page d'accueil (liste des critiques).
 */
header('Location: accueil.php');
exit;
