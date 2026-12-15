<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Vérifie que l'utilisateur est connecté et a le rôle Admin (1)
if (!isset($_SESSION['user']) || (int)$_SESSION['user']['role'] !== 3) {
    http_response_code(403);
    die("Accès refusé (403) : Espace réservé aux administrateurs.");
}