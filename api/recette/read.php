<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../models/Recette.php';

$data = Recette::readAll();
echo json_encode($data);