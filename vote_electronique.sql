CREATE DATABASE IF NOT EXISTS vote_electronique
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE vote_electronique;

CREATE TABLE IF NOT EXISTS candidats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    photo VARCHAR(255) NOT NULL,
    programme TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_etudiant VARCHAR(20) NOT NULL,
    id_candidat INT NOT NULL,
    date_vote DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_votes_id_etudiant UNIQUE (id_etudiant),
    CONSTRAINT fk_votes_candidat
        FOREIGN KEY (id_candidat) REFERENCES candidats(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO candidats (id, nom, photo, programme) VALUES
(1, 'Ilyas', 'assets/images/ilyas.jpg', 'Modernisation de l''ecole
Plus d''activites
Amelioration des salles'),
(2, 'Fati', 'assets/images/fati.png', 'Soutien aux etudiants
Clubs
Communication'),
(3, 'Sara', 'assets/images/sara.png', 'Bibliotheque numerique
Organisation d''evenements
Developpement informatique')
ON DUPLICATE KEY UPDATE
    nom = VALUES(nom),
    photo = VALUES(photo),
    programme = VALUES(programme);
