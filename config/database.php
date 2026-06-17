<?php
// ============================================================
// FILE: config/database.php
// ============================================================
// Database configuration (VULNERABLE for learning purposes)
// ============================================================
$db_host = 'localhost';
$db_user = 'tutorbhaiya';
$db_pass = 'tutorbhaiya';
$db_name = 'tutorbhaiya';

// Disable throwing exceptions on SQL errors for easier SQLi testing/debugging
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
