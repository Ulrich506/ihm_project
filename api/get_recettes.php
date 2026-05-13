<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Recette.php';

$recettes = Recette::getAll();

// On transforme le tableau PHP en format JSON pour le futur Front-End
echo json_encode($recettes);
?>