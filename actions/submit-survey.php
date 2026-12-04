<?php
/**
 * EcoSmart – Process Survey Submission
 * File: actions/submit-survey.php
 */
session_start();
require_once '../config/database.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Sanitize and collect the data
    // If name is empty, set it to "Anonymous"
    $name = !empty(trim($_POST['name'])) ? trim($_POST['name']) : 'Anonymous';
    
    $locality = trim($_POST['locality']);
    $segregates_wet_dry = $_POST['segregates_wet_dry'];
    $recycles_waste = $_POST['recycles_waste'];
    $knows_ewaste = $_POST['knows_ewaste'];
    $has_separate_bins = $_POST['has_separate_bins'];

    // 2. Basic Validation
    if (empty($locality) || empty($segregates_wet_dry) || empty($recycles_waste) || empty($knows_ewaste) || empty($has_separate_bins)) {
        $_SESSION['error_msg'] = "Please fill in all required fields.";
        header("Location: ../modules/community-survey.php");
        exit();
    }

    // 3. Insert into Database using Prepared Statements
    try {
        $sql = "INSERT INTO survey_responses (name, locality, segregates_wet_dry, recycles_waste, knows_ewaste, has_separate_bins) 
                VALUES (:name, :locality, :segregates, :recycles, :ewaste, :bins)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => htmlspecialchars($name),
            ':locality' => htmlspecialchars($locality),
            ':segregates' => $segregates_wet_dry,
            ':recycles' => $recycles_waste,
            ':ewaste' => $knows_ewaste,
            ':bins' => $has_separate_bins
        ]);

        // Success message
        $_SESSION['success_msg'] = "🎉 Thank you! Your survey response has been recorded successfully.";
        
    } catch (PDOException $e) {
        // Error message (in a real production app, log this error instead of showing it)
        $_SESSION['error_msg'] = "Database Error: Could not save your response. " . $e->getMessage();
    }

    // 4. Redirect back to the survey page
    header("Location: ../modules/community-survey.php");
    exit();

} else {
    // If someone tries to access this file directly without submitting the form
    header("Location: ../modules/community-survey.php");
    exit();
}
?>