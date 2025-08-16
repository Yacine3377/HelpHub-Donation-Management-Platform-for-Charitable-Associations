/*table associations */
CREATE TABLE  associations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    cin VARCHAR(8) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom_association VARCHAR(100) NOT NULL,
    adresse_association TEXT NOT NULL,
    identifiant_fiscal VARCHAR(6) NOT NULL UNIQUE,
    logo_path VARCHAR(255),
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_cin CHECK (cin REGEXP '^[0-9]{8}$'),
    CONSTRAINT chk_id_fiscal CHECK (identifiant_fiscal REGEXP '^\\$[A-Z]{3}[0-9]{2}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* table donateurs */
CREATE TABLE donateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    cin VARCHAR(8) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_donateur_cin CHECK (cin REGEXP '^[0-9]{8}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* table projets */ 
CREATE TABLE projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    association_id INT NOT NULL,
    titre VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    montant_goal DECIMAL(10,2) NOT NULL,
    montant_actuel DECIMAL(10,2) DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_limite DATE NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    statut ENUM('actif', 'complet', 'expiré') DEFAULT 'actif',
    FOREIGN KEY (association_id) REFERENCES associations(id) ON DELETE CASCADE,
    CONSTRAINT chk_montant CHECK (montant_goal > 0),
    CONSTRAINT chk_date CHECK (date_limite > CURRENT_DATE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* dons */
CREATE TABLE IF NOT EXISTS dons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donateur_id INT NOT NULL,
    projet_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date_don TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donateur_id) REFERENCES donateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE
);