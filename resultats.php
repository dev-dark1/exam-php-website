<?php
require_once __DIR__ . '/db.php';

$pageTitle = 'Resultats - Systeme de Vote Electronique';
$dbError = null;
$results = [];

try {
    $results = fetchResults();
} catch (Throwable $exception) {
    $dbError = $exception->getMessage();
}

$totalVotes = array_sum(array_map(static fn (array $row): int => (int) $row['total_votes'], $results));
$candidateCount = count($results);
$bestScore = $results ? (int) $results[0]['total_votes'] : 0;
$winnerName = $bestScore > 0 ? (string) $results[0]['nom'] : 'Aucun vote';
$winnerPercent = $totalVotes > 0 ? round(($bestScore / $totalVotes) * 100, 1) : 0;

$chartLabels = [];
$chartVotes = [];
$chartPercents = [];

foreach ($results as $row) {
    $votes = (int) $row['total_votes'];
    $chartLabels[] = (string) $row['nom'];
    $chartVotes[] = $votes;
    $chartPercents[] = $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0;
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container reveal">
        <p class="eyebrow">Scrutin en direct</p>
        <h1>Resultats dynamiques</h1>
        <p>Les statistiques, le classement et les graphiques sont calcules directement depuis MySQL.</p>
    </div>
</section>

<section class="container section results-page">
    <?php if ($dbError): ?>
        <div class="alert alert-error"><?= e($dbError) ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <article class="stat-card reveal">
            <span class="stat-icon" aria-hidden="true">📊</span>
            <span class="stat-number compact"><?= (int) $totalVotes ?></span>
            <span class="stat-label">Total Votes</span>
        </article>
        <article class="stat-card reveal">
            <span class="stat-icon" aria-hidden="true">👥</span>
            <span class="stat-number compact"><?= (int) $candidateCount ?></span>
            <span class="stat-label">Nombre de Candidats</span>
        </article>
        <article class="stat-card reveal winner-card">
            <span class="stat-icon" aria-hidden="true">🏆</span>
            <span class="stat-name"><?= e($winnerName) ?></span>
            <span class="stat-label">Gagnant</span>
        </article>
        <article class="stat-card reveal">
            <span class="stat-icon" aria-hidden="true">📈</span>
            <span class="stat-number compact"><?= e((string) $winnerPercent) ?>%</span>
            <span class="stat-label">Pourcentage du gagnant</span>
        </article>
    </div>

    <div class="results-layout">
        <div class="table-shell reveal">
            <table class="results-table">
                <thead>
                    <tr>
                        <th>Classement</th>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Votes</th>
                        <th>Progression</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $index => $candidate): ?>
                        <?php
                        $votes = (int) $candidate['total_votes'];
                        $percent = $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0;
                        $isWinner = $index === 0 && $bestScore > 0;
                        $rankLabels = ['🥇 1er', '🥈 2eme', '🥉 3eme'];
                        $rank = $rankLabels[$index] ?? (($index + 1) . 'eme');
                        ?>
                        <tr class="<?= $isWinner ? 'winner-row' : '' ?>">
                            <td><strong><?= e($rank) ?></strong></td>
                            <td>
                                <img class="table-photo" src="<?= e($candidate['photo']) ?>" alt="Photo de <?= e($candidate['nom']) ?>">
                            </td>
                            <td>
                                <strong><?= e($candidate['nom']) ?></strong>
                                <span class="candidate-score"><?= $votes ?> votes (<?= e((string) $percent) ?>%)</span>
                                <?php if ($isWinner): ?>
                                    <span class="winner-badge">🏆 Gagnant</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $votes ?></td>
                            <td>
                                <div class="progress" aria-label="<?= e((string) $percent) ?>%">
                                    <span style="width: <?= e((string) $percent) ?>%"></span>
                                </div>
                                <small><?= e((string) $percent) ?>%</small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="leaderboard reveal">
            <h2>Classement</h2>
            <?php foreach ($results as $index => $candidate): ?>
                <?php
                $votes = (int) $candidate['total_votes'];
                $percent = $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0;
                ?>
                <article class="leaderboard-item">
                    <span><?= e(($index + 1) . '. ' . $candidate['nom']) ?></span>
                    <strong><?= $votes ?> votes - <?= e((string) $percent) ?>%</strong>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <section class="charts-section reveal" aria-label="Graphiques des resultats">
        <div class="section-heading">
            <p class="eyebrow">Graphiques Chart.js</p>
            <h2>Visualisation professionnelle</h2>
        </div>
        <div class="charts-grid">
            <article class="chart-card">
                <h3>Pie Chart</h3>
                <canvas id="pieChart"></canvas>
            </article>
            <article class="chart-card">
                <h3>Doughnut Chart</h3>
                <canvas id="doughnutChart"></canvas>
            </article>
            <article class="chart-card">
                <h3>Bar Chart</h3>
                <canvas id="barChart"></canvas>
            </article>
            <article class="chart-card">
                <h3>Horizontal Bar</h3>
                <canvas id="horizontalBarChart"></canvas>
            </article>
            <article class="chart-card wide-chart">
                <h3>Line Chart</h3>
                <canvas id="lineChart"></canvas>
            </article>
        </div>
    </section>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.voteResults = {
        labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
        votes: <?= json_encode($chartVotes) ?>,
        percents: <?= json_encode($chartPercents) ?>
    };
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
