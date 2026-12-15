<?php
$host = 'localhost';
$dbname = 'revieweo';
$username = 'root';
$password = ''; // Vide par défaut sur WampServer

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion BDD : " . $e->getMessage());
}?>