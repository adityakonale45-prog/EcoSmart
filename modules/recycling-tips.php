<?php
/**
 * EcoSmart – Recycling Tips
 * File: modules/recycling-tips.php
 */
include '../includes/header.php';
?>

<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Recycling & Sustainability Tips</h1>
        <p class="eco-hero-subtitle mx-auto">
            Small changes in our daily habits can have a massive impact on the environment. 
            Follow the 3 R's to become an EcoSmart citizen.
        </p>
    </div>
</section>

<section class="eco-section">
    <div class="container">
        <!-- The 3 R's -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="eco-card text-center h-100 border-top border-4 border-success">
                    <div class="display-4 mb-3">🚫</div>
                    <h3 class="eco-card-title">Reduce</h3>
                    <p class="eco-card-text">The best way to manage waste is to not create it. Buy only what you need and avoid single-use items.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="eco-card text-center h-100 border-top border-4 border-success">
                    <div class="display-4 mb-3">🔄</div>
                    <h3 class="eco-card-title">Reuse</h3>
                    <p class="eco-card-text">Give items a second life. Use glass jars for storage, refill water bottles, and donate old clothes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="eco-card text-center h-100 border-top border-4 border-success">
                    <div class="display-4 mb-3">♻️</div>
                    <h3 class="eco-card-title">Recycle</h3>
                    <p class="eco-card-text">Segregate and send materials like paper, plastic, and glass to recycling centres so they can be turned into new products.</p>
                </div>
            </div>
        </div>

        <hr class="my-5">

        <!-- Specific Tips -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <h4 class="mb-3 text-success">🌊 Water Conservation</h4>
                    <ul class="text-muted">
                        <li class="mb-2">Turn off the tap while brushing your teeth or shaving.</li>
                        <li class="mb-2">Fix leaking faucets and pipes immediately.</li>
                        <li class="mb-2">Use a bucket instead of a hose to wash your car.</li>
                        <li class="mb-2">Reuse water from washing vegetables to water your plants.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <h4 class="mb-3 text-success">🌱 Home Composting</h4>
                    <ul class="text-muted">
                        <li class="mb-2">Collect vegetable peels and fruit scraps in a separate container.</li>
                        <li class="mb-2">Mix them with dry leaves or shredded paper in a pit or bin.</li>
                        <li class="mb-2">Keep it moist and turn it every few weeks.</li>
                        <li class="mb-2">In 2-3 months, you will have nutrient-rich compost for your plants!</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>