<?php
// ============================================================
// FILE: config/database.php
// ============================================================
// Database configuration (VULNERABLE for learning purposes)
// ============================================================
$db_host = 'localhost';
$db_user = 'tutorbhaiya';          // Revert back to your custom user
$db_pass = 'tutorbhaiya123';       // Revert back to your password
$db_name = 'tutorbhaiya';          // Keep this one (no underscore!)

// Disable throwing exceptions on SQL errors for easier SQLi testing/debug
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
