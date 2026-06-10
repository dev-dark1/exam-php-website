<?php
require_once __DIR__ . '/db.php';

$pageTitle = 'Candidats - Systeme de Vote Electronique';
$dbError = null;
$candidates = [];

try {
    $candidates = fetchCandidates();
} catch (Throwable $exception) {
    $dbError = $exception->getMessage();
}

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-content reveal">
        <p class="eyebrow">Election annuelle du delegue</p>
        <h1>Consultez les candidats et votez une seule fois.</h1>
        <p class="hero-text">
            Une application PHP/MySQL sous XAMPP pour choisir un candidat, enregistrer le vote et suivre les resultats en direct.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#candidats">Voir les candidats</a>
            <a class="btn btn-outline" href="resultats.php">Voir les resultats</a>
        </div>
    </div>
    <div class="hero-panel reveal">
        <span class="stat-number"><?= count($candidates) ?></span>
        <span class="stat-label">candidats depuis MySQL</span>
    </div>
</section>

<?php if ($dbError): ?>
    <section class="container">
        <div class="alert alert-error"><?= e($dbError) ?></div>
    </section>
<?php endif; ?>

<section class="container section" id="candidats">
    <div class="section-heading reveal">
        <p class="eyebrow">Liste officielle</p>
        <h2>Candidats</h2>
    </div>

    <div class="candidate-grid">
        <?php foreach ($candidates as $candidate): ?>
            <article class="candidate-card reveal">
                <div class="candidate-photo">
                    <img src="<?= e($candidate['photo']) ?>" alt="Photo de <?= e($candidate['nom']) ?>">
                </div>
                <div class="candidate-body">
                    <span class="candidate-badge">Candidat</span>
                    <h3><?= e($candidate['nom']) ?></h3>
                    <ul class="program-list">
                        <?php foreach (programmeItems($candidate['programme']) as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn btn-primary full-width" href="vote.php?id=<?= (int) $candidate['id'] ?>">Voter</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
