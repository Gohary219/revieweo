

DROP DATABASE IF EXISTS revieweo;
CREATE DATABASE revieweo CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE revieweo;

-- ---------------------------------------------------------------------
-- Structure
-- ---------------------------------------------------------------------

CREATE TABLE user (
    id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(100) NOT NULL,
    email VARCHAR(250) NOT NULL,
    password VARCHAR(250) NOT NULL,            
    role INT NOT NULL DEFAULT 3,
    CONSTRAINT uq_utilisateur_email UNIQUE (email),
    CONSTRAINT uq_utilisateur_pseudo UNIQUE (pseudo)
);

CREATE TABLE critique (
    id_critique INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(50) NOT NULL,
    album VARCHAR(100) NOT NULL,
    artiste VARCHAR(100) NOT NULL,
    contenu TEXT NOT NULL,
    note INT NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    epingle BOOLEAN NOT NULL DEFAULT FALSE,
    id_user INT UNSIGNED NOT NULL,
    CONSTRAINT fk_critique_user FOREIGN KEY (id_user)
        REFERENCES user(id_user) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT chk_critique_note CHECK (note > 0 AND note < 6)
);

CREATE TABLE categorie (
    id_categorie INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    CONSTRAINT uq_categorie_nom UNIQUE (nom)
);

CREATE TABLE appartenir (
    id_critique INT UNSIGNED,
    id_categorie INT UNSIGNED,
    CONSTRAINT pk_appartenir PRIMARY KEY (id_critique, id_categorie),
    CONSTRAINT fk_appartenir_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id_critique) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_appartenir_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE liker (
    id_user INT UNSIGNED,
    id_critique INT UNSIGNED,
    CONSTRAINT pk_liker PRIMARY KEY (id_user, id_critique),
    CONSTRAINT fk_liker_user FOREIGN KEY (id_user)
        REFERENCES user(id_user) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_liker_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id_critique) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE commentaire (
    id_commentaire INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user INT UNSIGNED,
    id_critique INT UNSIGNED,
    CONSTRAINT fk_commentaire_user FOREIGN KEY (id_user)
        REFERENCES user(id_user) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_commentaire_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id_critique) ON DELETE CASCADE ON UPDATE CASCADE
);





