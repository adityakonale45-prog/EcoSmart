<?php
/**
 * EcoSmart – Waste Categories Guide
 * File: modules/waste-categories.php
 */
include '../includes/header.php';
?>

<!-- Page Header -->
<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Waste Categories Guide</h1>
        <p class="eco-hero-subtitle mx-auto">
            Understanding how to separate your waste is the most important step. Explore the four main categories below to learn what goes where.
        </p>
    </div>
</section>

<!-- Main Content -->
<section class="eco-section">
    <div class="container">
        <div class="row g-5">
            
            <!-- Wet Waste -->
            <div class="col-lg-6">
                <div class="eco-card h-100">
                    <div class="eco-card-icon wet">🥬</div>
                    <h2 class="eco-card-title">Wet Waste (Biodegradable)</h2>
                    <p class="eco-card-text">Wet waste consists of organic materials that decompose naturally.</p>
                    <h6 class="mt-3 mb-2"><strong>Examples:</strong></h6>
                    <ul class="text-muted">
                        <li>Vegetable peels & fruit waste</li>
                        <li>Food leftovers</li>
                        <li>Tea leaves & coffee grounds</li>
                        <li>Garden leaves & flowers</li>
                    </ul>
                    <h6 class="mt-3 mb-2"><strong>How to Dispose:</strong></h6>
                    <p class="text-muted">Use the <strong>Green Bin</strong>. Best method is home composting. It converts into nutrient-rich manure for plants.</p>
                </div>
            </div>

            <!-- Dry Waste -->
            <div class="col-lg-6">
                <div class="eco-card h-100">
                    <div class="eco-card-icon dry">📦</div>
                    <h2 class="eco-card-title">Dry Waste (Recyclable)</h2>
                    <p class="eco-card-text">Dry waste consists of non-biodegradable materials that can be recycled or reused.</p>
                    <h6 class="mt-3 mb-2"><strong>Examples:</strong></h6>
                    <ul class="text-muted">
                        <li>Paper, newspapers & cardboard</li>
                        <li>Plastic bottles & containers</li>
                        <li>Glass bottles & jars</li>
                        <li>Metal cans & tins</li>
                    </ul>
                    <h6 class="mt-3 mb-2"><strong>How to Dispose:</strong></h6>
                    <p class="text-muted">Use the <strong>Blue Bin</strong>. Clean and dry the items before throwing them. Give them to local recyclers.</p>
                </div>
            </div>

            <!-- Hazardous Waste -->
            <div class="col-lg-6">
                <div class="eco-card h-100">
                    <div class="eco-card-icon hazardous">⚠️</div>
                    <h2 class="eco-card-title">Hazardous Waste</h2>
                    <p class="eco-card-text">These items contain toxic chemicals and pose a danger to health and the environment.</p>
                    <h6 class="mt-3 mb-2"><strong>Examples:</strong></h6>
                    <ul class="text-muted">
                        <li>Batteries (AA, AAA, button cells)</li>
                        <li>Chemicals & pesticides</li>
                        <li>Paint containers & solvents</li>
                        <li>Expired medicines</li>
                    </ul>
                    <h6 class="mt-3 mb-2"><strong>How to Dispose:</strong></h6>
                    <p class="text-muted">Do <strong>NOT</strong> put these in regular bins. Take them to designated hazardous waste collection centres.</p>
                </div>
            </div>

            <!-- E-Waste -->
            <div class="col-lg-6">
                <div class="eco-card h-100">
                    <div class="eco-card-icon ewaste">📱</div>
                    <h2 class="eco-card-title">E-Waste (Electronic)</h2>
                    <p class="eco-card-text">Discarded electronic devices contain heavy metals but also precious resources like gold and copper.</p>
                    <h6 class="mt-3 mb-2"><strong>Examples:</strong></h6>
                    <ul class="text-muted">
                        <li>Old mobile phones & chargers</li>
                        <li>Computers & laptops</li>
                        <li>Monitors & printers</li>
                        <li>Cables & electronic accessories</li>
                    </ul>
                    <h6 class="mt-3 mb-2"><strong>How to Dispose:</strong></h6>
                    <p class="text-muted">Only give e-waste to <strong>Authorized E-Waste Recyclers</strong>. Never throw them in the trash.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>