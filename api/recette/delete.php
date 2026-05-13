<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../models/Recette.php';

$id = $_GET['id'] ?? null;
if ($id && Recette::delete($id)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "ID invalide"]);
}