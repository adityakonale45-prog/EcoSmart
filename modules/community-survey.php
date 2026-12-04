<?php
/**
 * EcoSmart – Community Survey
 * File: modules/community-survey.php
 */
session_start(); // Start session to display success/error messages
include '../includes/header.php';
?>

<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Community Survey</h1>
        <p class="eco-hero-subtitle mx-auto">
            Your feedback helps us understand the waste management habits of our community. 
            It takes less than 2 minutes! Your responses are completely anonymous.
        </p>
    </div>
</section>

<section class="eco-section pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="eco-card p-4 p-md-5">
                    
                    <!-- Display Success or Error Messages -->
                    <?php if (isset($_SESSION['success_msg'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $_SESSION['success_msg']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['success_msg']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error_msg'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $_SESSION['error_msg']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['error_msg']); ?>
                    <?php endif; ?>

                    <!-- The Survey Form -->
                    <form action="../actions/submit-survey.php" method="POST">
                        
                        <!-- Name (Optional) -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">Your Name <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Leave blank to remain anonymous">
                        </div>

                        <!-- Locality (Required) -->
                        <div class="mb-4">
                            <label for="locality" class="form-label fw-bold">Locality / Area <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="locality" name="locality" placeholder="e.g., Green Park, Sector 15" required>
                        </div>

                        <!-- Segregates Wet/Dry -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block">Do you separate wet and dry waste at home? <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="segregates_wet_dry" id="seg1" value="Yes" required>
                                <label class="form-check-label" for="seg1">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="segregates_wet_dry" id="seg2" value="No">
                                <label class="form-check-label" for="seg2">No</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="segregates_wet_dry" id="seg3" value="Sometimes">
                                <label class="form-check-label" for="seg3">Sometimes</label>
                            </div>
                        </div>

                        <!-- Recycles Waste -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block">Do you recycle plastic and paper? <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="recycles_waste" id="rec1" value="Yes" required>
                                <label class="form-check-label" for="rec1">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="recycles_waste" id="rec2" value="No">
                                <label class="form-check-label" for="rec2">No</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="recycles_waste" id="rec3" value="Sometimes">
                                <label class="form-check-label" for="rec3">Sometimes</label>
                            </div>
                        </div>

                        <!-- Knows E-Waste -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block">Do you know how to dispose of e-waste safely? <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="knows_ewaste" id="ew1" value="Yes" required>
                                <label class="form-check-label" for="ew1">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="knows_ewaste" id="ew2" value="No">
                                <label class="form-check-label" for="ew2">No</label>
                            </div>
                        </div>

                        <!-- Separate Bins -->
                        <div class="mb-5">
                            <label class="form-label fw-bold d-block">Do you have separate dustbins at home? <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_separate_bins" id="bin1" value="Yes" required>
                                <label class="form-check-label" for="bin1">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_separate_bins" id="bin2" value="No">
                                <label class="form-check-label" for="bin2">No</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit" class="eco-btn-primary w-100 py-3" style="font-size: 1.1rem;">
                                Submit My Response
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>