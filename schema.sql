drop database if exists skillhub_db;
create database skillhub_db;
SET NAMES utf8mb4;
USE skillhub_db;

CREATE TABLE categories (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom ENUM('Développement Web','Design','Marketing Digital','Data','Management') NOT NULL
);

CREATE TABLE formateurs (
    id_formateur INT AUTO_INCREMENT PRIMARY KEY,
    formateur_nom VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    descript TEXT NOT NULL,
    categorie_id int not null,
    formateur_id INT NOT NULL,
    niveau ENUM('Débutant','Intermédiaire','Avancé') NOT NULL,
    duree_heures INT NOT NULL CHECK (duree_heures > 0),
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    date_debut DATE NOT NULL,
    nombre_places INT NOT NULL CHECK (nombre_places > 0),
    image_url VARCHAR(255) NOT NULL,
    statut ENUM('Disponible','Complet','Annulé') NOT NULL DEFAULT 'Disponible',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id_categorie) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id_formateur) ON DELETE CASCADE ON UPDATE CASCADE
);