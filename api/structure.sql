CREATE DATABASE IF NOT EXISTS cooperative_db;
USE cooperative_db;

CREATE TABLE vehicules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL,
    capacite INT
);

CREATE TABLE recettes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicule_id INT,
    montant DECIMAL(10,2),
    date_recette DATE,
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(id)
);