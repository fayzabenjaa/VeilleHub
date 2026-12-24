use veillehub;

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prnom VARCHAR(50) NOT NULL,
    Email VARCHAR(50) NOT NULL
);

ALTER TABLE formateurs
ADD CONSTRAINT unique_email UNIQUE (Email);

CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(50) NOT NULL,
    categorie ENUM('front', 'back', 'bdd', 'outils', 'soft_skills') NOT NULL,
    difficulte TINYINT NOT NULL CHECK (difficulte IN (1, 2, 3)),
    description TEXT,
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id)
);

CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    classe VARCHAR(50) NOT NULL DEFAULT 'A1'
);

CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2) NULL CHECK (note >= 0 AND note <= 20),
    feedback TEXT,
    FOREIGN KEY (apprenant_id) REFERENCES apprenants(id),
    FOREIGN KEY (sujet_id) REFERENCES sujets(id) ON DELETE RESTRICT
);