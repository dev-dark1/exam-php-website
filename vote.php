<?php
require_once __DIR__ . '/db.php';

$pageTitle = 'Voter - Systeme de Vote Electronique';
$message = null;
$messageType = 'success';
$errors = [];
$dbError = null;
$candidates = [];
$selectedCandidateId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

try {
    $candidates = fetchCandidates();
} catch (Throwable $exception) {
    $dbError = $exception->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$dbError) {
    $studentId = strtoupper(trim((string) ($_POST['id_etudiant'] ?? '')));
    $studentName = trim((string) ($_POST['nom_etudiant'] ?? ''));
    $candidateId = filter_input(INPUT_POST, 'id_candidat', FILTER_VALIDATE_INT);

    if ($studentId === '' || strlen($studentId) > 20) {
        $errors[] = 'Identifiant etudiant obligatoire, avec 20 caracteres maximum.';
    }

    if ($studentName === '' || strlen($studentName) < 3) {
        $errors[] = 'Nom complet obligatoire.';
    }

    if (!$candidateId || !fetchCandidateById((int) $candidateId)) {
        $errors[] = 'Veuillez choisir un candidat valide.';
    }

    if (!$errors) {
        try {
            if (studentHasVoted($studentId)) {
                $message = '❌ Vous avez deja vote.';
                $messageType = 'warning';
            } else {
                registerVote($studentId, (int) $candidateId);
                $message = 'Vote enregistre avec succes';
                $messageType = 'success';
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $message = '❌ Vous avez deja vote.';
                $messageType = 'warning';
            } else {
                $message = 'Une erreur est survenue pendant l enregistrement du vote.';
                $messageType = 'error';
            }
        }
    }

    $selectedCandidateId = (int) ($candidateId ?: $selectedCandidateId);
}

$selectedCandidate = null;
foreach ($candidates as $candidate) {
    if ((int) $candidate['id'] === (int) $selectedCandidateId) {
        $selectedCandidate = $candidate;
        break;
    }
}

if (!$selectedCandidate && $candidates) {
    $selectedCandidate = $candidates[0];
    $selectedCandidateId = (int) $selectedCandidate['id'];
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container reveal">
        <p class="eyebrow">Formulaire de vote</p>
        <h1>Validez votre choix</h1>
        <p>Le vote est enregistre dans MySQL apres confirmation. Un identifiant etudiant ne peut voter qu une seule fois.</p>
    </div>
</section>

<section class="container vote-layout">
    <?php if ($dbError): ?>
        <div class="alert alert-error"><?= e($dbError) ?></div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="alert alert-<?= e($messageType) ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($selectedCandidate): ?>
        <article class="selected-card reveal">
            <img src="<?= e($selectedCandidate['photo']) ?>" alt="Photo de <?= e($selectedCandidate['nom']) ?>">
            <div>
                <p class="eyebrow">Candidat selectionne</p>
                <h2><?= e($selectedCandidate['nom']) ?></h2>
                <ul class="program-list">
                    <?php foreach (programmeItems($selectedCandidate['programme']) as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </article>
    <?php endif; ?>

    <form class="vote-form reveal" id="voteForm" method="post" action="vote.php" novalidate>
        <div class="form-row">
            <label for="id_etudiant">Identifiant etudiant</label>
            <input
                type="text"
                id="id_etudiant"
                name="id_etudiant"
                maxlength="20"
                placeholder="Ex : ETU2026001"
                value="<?= e($_POST['id_etudiant'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-row">
            <label for="nom_etudiant">Nom complet</label>
            <input
                type="text"
                id="nom_etudiant"
                name="nom_etudiant"
                placeholder="Votre nom complet"
                value="<?= e($_POST['nom_etudiant'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-row">
            <label for="id_candidat">Choisir un candidat</label>
            <select id="id_candidat" name="id_candidat" required>
                <?php foreach ($candidates as $candidate): ?>
                    <option
                        value="<?= (int) $candidate['id'] ?>"
                        <?= (int) $candidate['id'] === (int) $selectedCandidateId ? 'selected' : '' ?>
                    >
                        <?= e($candidate['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-primary submit-btn" type="submit" <?= $dbError || !$candidates ? 'disabled' : '' ?>>Soumettre mon vote</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
