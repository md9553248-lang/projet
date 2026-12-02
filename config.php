<?php
// Connexion à la base de données (paramètres par défaut de WampServer)
$host = 'localhost';
$base = 'gestion_etudiants';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$base;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion à la base : " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Échappe les données avant affichage (protection XSS)
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Message temporaire affiché après une action
function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }
