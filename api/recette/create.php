<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../models/Recette.php';

// Vérification si les données existent
if (!empty($_POST['vehicule_id']) && !empty($_POST['montant'])) {
    $res = Recette::create($_POST['vehicule_id'], $_POST['montant'], $_POST['date_recette'] ?? date('Y-m-d'));
    echo json_encode(["status" => $res ? "success" : "error"]);
} else {
    echo json_encode(["status" => "error", "message" => "Champs incomplets"]);
}