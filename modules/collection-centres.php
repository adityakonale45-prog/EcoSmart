<?php
/**
 * EcoSmart – Collection Centres
 * File: modules/collection-centres.php
 */
require_once '../config/database.php';
include '../includes/header.php';

// Fetch all centres from the database
$stmt = $pdo->query("SELECT * FROM collection_centres ORDER BY id ASC");
$centres = $stmt->fetchAll();
?>

<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Find a Collection Centre</h1>
        <p class="eco-hero-subtitle mx-auto">
            Drop off your segregated waste at these verified local centres. Click "View on Map" for directions.
        </p>
    </div>
</section>

<section class="eco-section pt-4">
    <div class="container">
        <div class="row g-4">
            <?php if (count($centres) > 0): ?>
                <?php foreach ($centres as $centre): ?>
                    <div class="col-lg-6">
                        <div class="eco-card h-100 d-flex flex-column">
                            <h3 class="eco-card-title mb-2"><?= htmlspecialchars($centre['centre_name']) ?></h3>
                            
                            <p class="text-muted mb-2">
                                <strong>📍 Address:</strong><br>
                                <?= htmlspecialchars($centre['address']) ?>
                            </p>
                            
                            <p class="text-muted mb-2">
                                <strong>📞 Contact:</strong> <?= htmlspecialchars($centre['contact_info']) ?>
                            </p>
                            
                            <p class="text-muted mb-4">
                                <strong>🗑️ Accepts:</strong><br>
                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($centre['accepted_waste']) ?></span>
                            </p>

                            <!-- Button pushed to the bottom using mt-auto -->
                            <div class="mt-auto">
                                <a href="<?= htmlspecialchars($centre['map_link']) ?>" target="_blank" class="eco-btn-outline w-100 text-center">
                                    🗺️ View on Map
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No collection centres found in the database yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>