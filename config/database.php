<?php
/**
 * EcoSmart – Database Connection
 * File: config/database.php
 * Purpose: Creates a reusable PDO connection to ecosmart_db
 */

// ---- Database credentials (XAMPP defaults) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecosmart_db');
define('DB_USER', 'root');
define('DB_PASS', '');         // XAMPP default: empty password
define('DB_PORT', 3306);       // MySQL default port

// ---- Establish PDO connection ----
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // fetch rows as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                   // use real prepared statements
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // In production, never echo raw errors. For development, this helps debugging.
    die("❌ Database connection failed. Please check config/database.php. Error: " . $e->getMessage());
}