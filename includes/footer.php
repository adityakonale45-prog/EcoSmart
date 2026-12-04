<?php
$basePath = (strpos($_SERVER['SCRIPT_NAME'], '/modules/') !== false) ? '../' : '';
?>
<footer class="eco-footer mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <h5 class="eco-footer-title">EcoSmart</h5>
                <p class="eco-footer-text">
                    A community-driven platform for smart waste management and recycling awareness.
                </p>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="eco-footer-heading">Explore</h6>
                <ul class="list-unstyled eco-footer-links">
                    <li><a href="<?= $basePath ?>index.php">Home</a></li>
                    <li><a href="<?= $basePath ?>modules/waste-categories.php">Waste Guide</a></li>
                    <li><a href="<?= $basePath ?>modules/search-waste.php">Search</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="eco-footer-heading">Community</h6>
                <ul class="list-unstyled eco-footer-links">
                    <li><a href="<?= $basePath ?>modules/collection-centres.php">Centres</a></li>
                    <li><a href="<?= $basePath ?>modules/community-survey.php">Survey</a></li>
                    <li><a href="<?= $basePath ?>modules/dashboard.php">Dashboard</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="eco-footer-heading">Our Mission</h6>
                <p class="eco-footer-text">
                    Educate. Segregate. Recycle. Together, we can reduce landfill waste.
                </p>
            </div>
        </div>
        <hr class="eco-footer-divider">
        <p class="text-center mb-0 eco-footer-copy">
            © <?= date('Y') ?> EcoSmart – COCE301 Project Based Learning
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS in the main folder -->
<script src="<?= $basePath ?>script.js"></script>
</body>
</html>