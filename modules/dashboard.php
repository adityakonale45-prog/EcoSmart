<?php
/**
 * EcoSmart – Community Dashboard
 * File: modules/dashboard.php
 */
require_once '../config/database.php';
include '../includes/header.php';

// --- 1. FETCH STATISTICS FROM DATABASE ---

// Total Responses
$totalQuery = $pdo->query("SELECT COUNT(*) FROM survey_responses");
$totalResponses = $totalQuery->fetchColumn();

// If there are no responses yet, prevent division by zero
if ($totalResponses == 0) {
    $totalResponses = 1; // Temporary fix for calculation, we'll handle the display below
    $hasData = false;
} else {
    $hasData = true;
}

// Segregation Stats
$segQuery = $pdo->query("SELECT segregates_wet_dry, COUNT(*) as count FROM survey_responses GROUP BY segregates_wet_dry");
$segData = ['Yes' => 0, 'No' => 0, 'Sometimes' => 0];
while ($row = $segQuery->fetch()) {
    $segData[$row['segregates_wet_dry']] = $row['count'];
}
$segYesPercent = round(($segData['Yes'] / $totalResponses) * 100);

// Recycling Stats
$recQuery = $pdo->query("SELECT recycles_waste, COUNT(*) as count FROM survey_responses GROUP BY recycles_waste");
$recData = ['Yes' => 0, 'No' => 0, 'Sometimes' => 0];
while ($row = $recQuery->fetch()) {
    $recData[$row['recycles_waste']] = $row['count'];
}
$recYesPercent = round(($recData['Yes'] / $totalResponses) * 100);

// E-Waste Knowledge Stats
$ewQuery = $pdo->query("SELECT knows_ewaste, COUNT(*) as count FROM survey_responses GROUP BY knows_ewaste");
$ewData = ['Yes' => 0, 'No' => 0];
while ($row = $ewQuery->fetch()) {
    $ewData[$row['knows_ewaste']] = $row['count'];
}
$ewYesPercent = round(($ewData['Yes'] / $totalResponses) * 100);

// Separate Bins Stats
$binQuery = $pdo->query("SELECT has_separate_bins, COUNT(*) as count FROM survey_responses GROUP BY has_separate_bins");
$binData = ['Yes' => 0, 'No' => 0];
while ($row = $binQuery->fetch()) {
    $binData[$row['has_separate_bins']] = $row['count'];
}
$binYesPercent = round(($binData['Yes'] / $totalResponses) * 100);

?>

<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Community Dashboard</h1>
        <p class="eco-hero-subtitle mx-auto">
            Live statistics based on community survey responses. See how our neighbourhood is doing!
        </p>
    </div>
</section>

<section class="eco-section pt-4">
    <div class="container">
        
        <?php if (!$hasData): ?>
            <div class="alert alert-info text-center">
                <strong>No survey data available yet.</strong> Please take the <a href="community-survey.php">Community Survey</a> to generate statistics!
            </div>
        <?php endif; ?>

        <!-- Top Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-6">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $totalResponses : 0 ?></div>
                    <div class="eco-stat-label">Total Responses</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $segYesPercent : 0 ?>%</div>
                    <div class="eco-stat-label">Segregate Wet/Dry</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $recYesPercent : 0 ?>%</div>
                    <div class="eco-stat-label">Recycle Waste</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $ewYesPercent : 0 ?>%</div>
                    <div class="eco-stat-label">Know E-Waste Rules</div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4">
            <!-- Doughnut Chart -->
            <div class="col-lg-6">
                <div class="eco-card p-4">
                    <h4 class="text-center mb-4">Waste Segregation Habits</h4>
                    <div style="position: relative; height:300px; width:100%">
                        <canvas id="segChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="col-lg-6">
                <div class="eco-card p-4">
                    <h4 class="text-center mb-4">Recycling & Bins Awareness</h4>
                    <div style="position: relative; height:300px; width:100%">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Load Chart.js from CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. Data from PHP passed to JavaScript using json_encode
    const segData = <?= json_encode(array_values($segData)) ?>;
    const recData = <?= json_encode(array_values($recData)) ?>;
    const ewData = <?= json_encode(array_values($ewData)) ?>;
    const binData = <?= json_encode(array_values($binData)) ?>;

    // 2. Doughnut Chart Configuration
    const ctxSeg = document.getElementById('segChart').getContext('2d');
    new Chart(ctxSeg, {
        type: 'doughnut',
        data: {
            labels: ['Yes', 'No', 'Sometimes'],
            datasets: [{
                data: segData,
                backgroundColor: ['#2e7d32', '#e53935', '#ffb300'], // Green, Red, Yellow
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 3. Bar Chart Configuration
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Recycle (Yes)', 'Recycle (No)', 'Recycle (Sometimes)', 'E-Waste (Yes)', 'E-Waste (No)', 'Bins (Yes)', 'Bins (No)'],
            datasets: [{
                label: 'Number of People',
                data: [recData[0], recData[1], recData[2], ewData[0], ewData[1], binData[0], binData[1]],
                backgroundColor: '#43a047',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>