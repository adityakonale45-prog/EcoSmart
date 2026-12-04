<?php
/**
 * EcoSmart – Search Waste Module
 * File: modules/search-waste.php
 */
require_once '../config/database.php'; // Connect to the database
include '../includes/header.php';

// Initialize variables
$searchQuery = '';
$results = [];
$searched = false;

// Check if the form was submitted
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $searched = true;
    $searchQuery = trim($_GET['q']);
    
    // We use a Prepared Statement to prevent SQL Injection (Security!)
    // The % signs mean "find this text anywhere in the name"
    $stmt = $pdo->prepare("SELECT * FROM waste_items WHERE item_name LIKE :search");
    $stmt->execute(['search' => '%' . $searchQuery . '%']);
    $results = $stmt->fetchAll();
}
?>

<!-- Page Header -->
<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Search Waste Item</h1>
        <p class="eco-hero-subtitle mx-auto mb-4">
            Not sure which bin to use? Type the name of any item below to find out how to dispose of it safely.
        </p>

        <!-- Search Form -->
        <form method="GET" action="search-waste.php" class="mx-auto" style="max-width: 600px;">
            <div class="input-group input-group-lg shadow-sm" style="border-radius: 50px; overflow: hidden;">
                <input type="text" name="q" class="form-control border-0 px-4" 
                       placeholder="e.g., Plastic Bottle, Battery, Banana..." 
                       value="<?= htmlspecialchars($searchQuery) ?>" required>
                <button class="btn eco-btn-primary px-4" type="submit" style="border-radius: 0;">
                    🔍 Search
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Results Section -->
<section class="eco-section pt-4">
    <div class="container">
        
        <?php if ($searched): ?>
            <h3 class="mb-4 text-center">Search Results for "<?= htmlspecialchars($searchQuery) ?>"</h3>
            
            <?php if (count($results) > 0): ?>
                <!-- We found items! Loop through them and display cards -->
                <div class="row justify-content-center g-4">
                    <?php foreach ($results as $item): ?>
                        <div class="col-md-8">
                            <div class="eco-card" style="border-left: 6px solid var(--eco-primary);">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h4 class="eco-card-title mb-0"><?= htmlspecialchars($item['item_name']) ?></h4>
                                    <span class="badge bg-success px-3 py-2" style="font-size: 0.9rem;">
                                        <?= htmlspecialchars($item['category']) ?>
                                    </span>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>🗑️ How to Dispose:</strong>
                                    <p class="text-muted mb-0"><?= htmlspecialchars($item['disposal_method']) ?></p>
                                </div>
                                
                                <div>
                                    <strong>♻️ Recycling/Reuse Tip:</strong>
                                    <p class="text-muted mb-0"><?= htmlspecialchars($item['recycling_tip']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- No items found -->
                <div class="alert alert-warning text-center mx-auto" style="max-width: 600px; border-radius: var(--eco-radius);">
                    <h5 class="alert-heading">😕 Item Not Found</h5>
                    <p class="mb-0">We couldn't find "<strong><?= htmlspecialchars($searchQuery) ?></strong>" in our database. Please try a different keyword (e.g., "Peel", "Plastic", "Phone").</p>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <!-- Initial state (before searching) -->
            <div class="text-center text-muted mt-4">
                <p>Popular searches: <a href="search-waste.php?q=Plastic" class="text-success">Plastic</a>, <a href="search-waste.php?q=Banana" class="text-success">Banana</a>, <a href="search-waste.php?q=Phone" class="text-success">Phone</a>, <a href="search-waste.php?q=Battery" class="text-success">Battery</a></p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include '../includes/footer.php'; ?>