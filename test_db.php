<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Database Connection</h2>";

$host = 'localhost';
$user = 'tutorbhaiya';
$pass = 'tutorbhaiya123';
$db = 'tutor_bhaiya';

echo "Host: $host<br>";
echo "User: $user<br>";
echo "Database: $db<br><br>";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    echo "❌ Connection failed: " . mysqli_connect_error() . "<br>";
} else {
    echo "✅ Connected successfully to database: <strong>$db</strong><br>";
    
    // Show tables
    $result = mysqli_query($conn, "SHOW TABLES");
    if ($result) {
        echo "<br>📋 Tables in '$db':<br>";
        while ($row = mysqli_fetch_row($result)) {
            echo "  - " . $row[0] . "<br>";
        }
    }
    
    mysqli_close($conn);
}
?>
