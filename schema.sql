use skillhub_db;


create table formateurs (
    id int AUTO_INCREMENT PRIMARY KEY,
    nom varchar(50) not null,
    email varchar(150) not null unique
)

create table formations  (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    descript TEXT NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    formateur_id int NOT NULL,
    niveau ENUM('Débutant', 'Intermédiaire', 'Avancé') NOT NULL,
    duree_heures INT NOT NULL check (duree_heures>0),
    prix DECIMAL(10,2) NOT NULL check (prix >=0),
    date_debut DATE NOT NULL,
    nombre_places INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'Disponible',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    foreign key(formateur_id) references formateurs(id)
);