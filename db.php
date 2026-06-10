<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'vote_electronique';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        initializeDatabase($pdo);

        return $pdo;
    } catch (PDOException $exception) {
        throw new RuntimeException(
            'Connexion impossible a MySQL. Importez vote_electronique.sql dans phpMyAdmin puis verifiez XAMPP.',
            0,
            $exception
        );
    }
}

function initializeDatabase(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS candidats (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100) NOT NULL,
            photo VARCHAR(255) NOT NULL,
            programme TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS votes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_etudiant VARCHAR(20) NOT NULL,
            id_candidat INT NOT NULL,
            date_vote DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT uq_votes_id_etudiant UNIQUE (id_etudiant),
            CONSTRAINT fk_votes_candidat
                FOREIGN KEY (id_candidat) REFERENCES candidats(id)
                ON UPDATE CASCADE
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $stmt = $pdo->prepare(
        'INSERT INTO candidats (id, nom, photo, programme) VALUES
            (1, :nom1, :photo1, :programme1),
            (2, :nom2, :photo2, :programme2),
            (3, :nom3, :photo3, :programme3)
         ON DUPLICATE KEY UPDATE
            nom = VALUES(nom),
            photo = VALUES(photo),
            programme = VALUES(programme)'
    );

    $stmt->execute([
        ':nom1' => 'Ilyas',
        ':photo1' => 'assets/images/ilyas.jpg',
        ':programme1' => "Modernisation de l'ecole\nPlus d'activites\nAmelioration des salles",
        ':nom2' => 'Fati',
        ':photo2' => 'assets/images/fati.png',
        ':programme2' => "Soutien aux etudiants\nClubs\nCommunication",
        ':nom3' => 'Sara',
        ':photo3' => 'assets/images/sara.png',
        ':programme3' => "Bibliotheque numerique\nOrganisation d'evenements\nDeveloppement informatique",
    ]);
}

function fetchCandidates(): array
{
    $stmt = getPDO()->query('SELECT id, nom, photo, programme FROM candidats ORDER BY id ASC');

    return $stmt->fetchAll();
}

function fetchCandidateById(int $id): ?array
{
    $stmt = getPDO()->prepare('SELECT id, nom, photo, programme FROM candidats WHERE id = ?');
    $stmt->execute([$id]);
    $candidate = $stmt->fetch();

    return $candidate ?: null;
}

function studentHasVoted(string $studentId): bool
{
    $stmt = getPDO()->prepare('SELECT * FROM votes WHERE id_etudiant = ? LIMIT 1');
    $stmt->execute([$studentId]);

    return (bool) $stmt->fetch();
}

function registerVote(string $studentId, int $candidateId): void
{
    $stmt = getPDO()->prepare(
        'INSERT INTO votes (id_etudiant, id_candidat, date_vote)
         VALUES (?, ?, NOW())'
    );

    $stmt->execute([$studentId, $candidateId]);
}

function fetchResults(): array
{
    $stmt = getPDO()->query(
        'SELECT
            c.id,
            c.nom,
            c.photo,
            c.programme,
            COUNT(v.id) AS total_votes
         FROM candidats c
         LEFT JOIN votes v ON v.id_candidat = c.id
         GROUP BY c.id, c.nom, c.photo, c.programme
         ORDER BY total_votes DESC, c.nom ASC'
    );

    return $stmt->fetchAll();
}

function programmeItems(string $programme): array
{
    $lines = preg_split('/\R+/', trim($programme));
    return array_values(array_filter(array_map('trim', $lines ?: [])));
}
