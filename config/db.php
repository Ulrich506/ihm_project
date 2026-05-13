<?php
// config/db.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cooperative_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Lance une exception en cas d'erreur
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Retourne des tableaux associatifs
        PDO::ATTR_EMULATE_PREPARES => false, // Désactive l'émulation pour plus de sécurité
    ];
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Échec connexion : " . $e->getMessage()]);
    exit;
}