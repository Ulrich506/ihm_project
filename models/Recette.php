<?php
// models/Recette.php
require_once __DIR__ . '/../config/db.php';

class Recette {
    // READ (Tout lire)
    public static function readAll() {
        global $pdo;
        $sql = "SELECT r.*, v.matricule FROM recettes r 
                LEFT JOIN vehicules v ON r.vehicule_id = v.id 
                ORDER BY r.date_recette DESC";
        return $pdo->query($sql)->fetchAll();
    }

    // READ ONE (Lire une seule ligne pour modification)
    public static function readOne($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM recettes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // CREATE
    public static function create($vehicule_id, $montant, $date) {
        global $pdo;
        $sql = "INSERT INTO recettes (vehicule_id, montant, date_recette) VALUES (?, ?, ?)";
        return $pdo->prepare($sql)->execute([$vehicule_id, $montant, $date]);
    }

    // UPDATE
    public static function update($id, $vehicule_id, $montant, $date) {
        global $pdo;
        $sql = "UPDATE recettes SET vehicule_id = ?, montant = ?, date_recette = ? WHERE id = ?";
        return $pdo->prepare($sql)->execute([$vehicule_id, $montant, $date, $id]);
    }

    // DELETE
    public static function delete($id) {
        global $pdo;
        return $pdo->prepare("DELETE FROM recettes WHERE id = ?")->execute([$id]);
    }
}