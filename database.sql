-- Base de données : gestion_etudiants
CREATE DATABASE IF NOT EXISTS gestion_etudiants
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE gestion_etudiants;

DROP TABLE IF EXISTS etudiants;
DROP TABLE IF EXISTS filieres;
DROP TABLE IF EXISTS niveaux;

CREATE TABLE niveaux (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  code    VARCHAR(10)  NOT NULL,
  libelle VARCHAR(100) NULL,
  CONSTRAINT uq_niveau_code UNIQUE (code)
) ENGINE=InnoDB;

CREATE TABLE filieres (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  code        VARCHAR(20)  NOT NULL,
  nom         VARCHAR(100) NOT NULL,
  description TEXT NULL,
  CONSTRAINT uq_filiere_code UNIQUE (code)
) ENGINE=InnoDB;

CREATE TABLE etudiants (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  matricule      VARCHAR(20)  NOT NULL,
  nom            VARCHAR(50)  NOT NULL,
  prenom         VARCHAR(80)  NOT NULL,
  date_naissance DATE         NOT NULL,
  email          VARCHAR(120) NOT NULL,
  filiere_id     INT NOT NULL,
  niveau_id      INT NOT NULL,
  CONSTRAINT uq_matricule UNIQUE (matricule),
  CONSTRAINT uq_email     UNIQUE (email),
  CONSTRAINT fk_etudiant_filiere FOREIGN KEY (filiere_id)
    REFERENCES filieres(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_etudiant_niveau FOREIGN KEY (niveau_id)
    REFERENCES niveaux(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Données de départ
INSERT INTO niveaux (code, libelle) VALUES
 ('L1','Licence 1'), ('L2','Licence 2'), ('L3','Licence 3');

INSERT INTO filieres (code, nom, description) VALUES
 ('D2A','Développement et administration des applications','Développement mobile, web et administration'),
 ('RT','Réseaux et télécommunications','Réseaux, systèmes et sécurité');

INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, filiere_id, niveau_id) VALUES
 ('UADB001','Diagne','Mouhamed','2004-03-12','mouhamed.diagne@example.com',1,2),
 ('UADB002','Ndiaye','Awa','2003-07-25','awa.ndiaye@example.com',2,1);
