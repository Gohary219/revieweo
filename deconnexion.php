<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/bdd.php";
require_once __DIR__ . "/includes/fonctions.php";

session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: connexion.php");
    exit;
}

if (isset($_SESSION["id_user"])) {
    unset($_SESSION["id_user"]);
    session_regenerate_id(true);
    ajouterFlash("msg ok", "La déconnexion a réussie.");
    header("Location: connexion.php");
    exit;
}