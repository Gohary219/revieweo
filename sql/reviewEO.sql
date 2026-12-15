CREATE TABLE user (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    pseudo   VARCHAR(50)  NOT NULL UNIQUE,   -- unique : règle de gestion
    email    VARCHAR(100) NOT NULL UNIQUE,   -- unique : règle de gestion
    password VARCHAR(255) NOT NULL,          -- stocké haché (password_hash)
    role     INT NOT NULL DEFAULT 1          -- rôle par défaut : utilisateur
);

-- ------------------------------------------------------------
-- Table categorie : les genres musicaux (Rap, Rock, Pop...)
-- ------------------------------------------------------------
CREATE TABLE categorie (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- ------------------------------------------------------------
-- Table critique : les critiques d'albums
-- id_user : l'auteur (un seul auteur par critique)
-- ------------------------------------------------------------
CREATE TABLE critique (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titre         VARCHAR(150) NOT NULL,
    album         VARCHAR(150) NOT NULL,
    artiste       VARCHAR(100) NOT NULL,
    contenu       TEXT NOT NULL,
    note          INT NOT NULL,
    date_creation DATE NOT NULL,
    epingle       BOOLEAN NOT NULL DEFAULT 0,   -- bonus : critique épinglée
    id_user       INT NOT NULL,
    -- la note doit être entre 1 et 5 (règle de gestion)
    CONSTRAINT chk_note CHECK (note BETWEEN 1 AND 5),
    -- si un user est supprimé, ses critiques le sont aussi
    FOREIGN KEY (id_user) REFERENCES user(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table de liaison critique_categorie (relation n,n)
-- Une critique peut avoir plusieurs genres.
-- La clé primaire double empêche les doublons.
-- ------------------------------------------------------------
CREATE TABLE critique_categorie (
    id_critique  INT NOT NULL,
    id_categorie INT NOT NULL,
    PRIMARY KEY (id_critique, id_categorie),
    -- suppression en cascade : si la critique disparaît, ses liens aussi
    FOREIGN KEY (id_critique)  REFERENCES critique(id)  ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table de liaison `like` (relation n,n)
-- Un user ne peut liker une critique qu'une seule fois (clé primaire double).
-- `like` est un mot réservé en SQL : on l'écrit entre accents graves.
-- ------------------------------------------------------------
CREATE TABLE `like` (
    id_user     INT NOT NULL,
    id_critique INT NOT NULL,
    PRIMARY KEY (id_user, id_critique),
    FOREIGN KEY (id_user)     REFERENCES user(id)     ON DELETE CASCADE,
    FOREIGN KEY (id_critique) REFERENCES critique(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Données de départ : quelques genres musicaux
-- ------------------------------------------------------------
INSERT INTO categorie (nom) VALUES
('Rap'), ('Rock'), ('Pop'), ('Jazz'), ('Électro'), ('R&B'), ('Metal');