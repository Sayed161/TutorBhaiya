<?php
// ============================================================
// FILE: profile.php (User Profile Page)
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - TutorBhaiya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f9; padding: 2rem; }
        .profile-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
        }
        .profile-container h2 { margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; }
        .profile-container h2 i { color: #fbbf24; }
        .info-group { margin-bottom: 1.2rem; }
        .info-label { font-weight: 600; color: #64748b; font-size: 0.9rem; text-transform: uppercase; }
        .info-val { font-size: 1.1rem; color: #0a1e33; margin-top: 0.2rem; }
        .back-btn {
            display: inline-block;
            background: #0a1e33;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            margin-top: 1.5rem;
            font-weight: 500;
        }
        .back-btn:hover { background: #1a3a5e; }
    </style>
</head>
<body>

<div class="profile-container">
    <h2><i class="fas fa-id-card"></i> My Profile</h2>
    
    <div class="info-group">
        <div class="info-label">Username</div>
        <div class="info-val"><?php echo htmlspecialchars($user['username']); ?></div>
    </div>
    
    <div class="info-group">
        <div class="info-label">Role</div>
        <div class="info-val"><?php echo htmlspecialchars($user['role']); ?></div>
    </div>
    
    <div class="info-group">
        <div class="info-label">Email</div>
        <div class="info-val"><?php echo htmlspecialchars($user['email'] ? $user['email'] : 'N/A'); ?></div>
    </div>

    <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
