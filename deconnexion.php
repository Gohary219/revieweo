<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/bdd.php";
require_once __DIR__ . "/includes/fonctions.php";

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

if (isset($_SESSION["user_id"])) {
    unset($_SESSION["user_id"]);
    session_regenerate_id(true);
    ajouterFlash("succes", "La déconnexion a réussie.");
    header("Location: connexion.php");
    exit;
}