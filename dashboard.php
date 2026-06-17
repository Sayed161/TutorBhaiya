<?php
// ============================================================
// FILE: dashboard.php (User Dashboard)
// ============================================================
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - TutorBhaiya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f9; padding: 2rem; }
        .dashboard {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
        }
        .dashboard h2 { margin-bottom: 0.5rem; }
        .dashboard .role { color: #64748b; margin-bottom: 1.5rem; }
        .dashboard .links { display: flex; gap: 1rem; flex-wrap: wrap; margin: 1.5rem 0; }
        .dashboard .links a {
            background: #f1f5f9;
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
            text-decoration: none;
            color: #0a1e33;
            font-weight: 500;
        }
        .dashboard .links a:hover { background: #e2e8f0; }
        .logout-btn {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            margin-top: 1rem;
        }
        .logout-btn:hover { background: #b91c1c; }
    </style>
</head>
<body>

<div class="dashboard">
    <h2><i class="fas fa-user-circle" style="color:#fbbf24;"></i> Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <div class="role">Role: <?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'student'; ?></div>
    
    <div class="links">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="courses.php"><i class="fas fa-book"></i> My Courses</a>
        <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin.php"><i class="fas fa-user-shield"></i> Admin Panel</a>
        <?php endif; ?>
    </div>
    
    <p>This is your learning dashboard. Track your progress, access courses, and connect with instructors.</p>
    
    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

</body>
</html>
