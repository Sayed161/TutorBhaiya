<?php
// ============================================================
// FILE: admin.php (Admin Panel with SQLi)
// ============================================================
// This demonstrates SQL injection in an admin context
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - TutorBhaiya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f9; padding: 2rem; }
        .admin-panel {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
        }
        .admin-panel h1 { display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem; }
        .admin-panel h1 i { color: #fbbf24; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; }
        .search-form { display: flex; gap: 0.8rem; margin: 1.5rem 0; flex-wrap: wrap; }
        .search-form input { flex: 1; padding: 0.6rem 1rem; border: 1px solid #d1d9e6; border-radius: 30px; }
        .search-form button { background: #0a1e33; color: white; border: none; padding: 0.6rem 1.8rem; border-radius: 30px; cursor: pointer; }
        .vuln-badge { background: #fef3c7; color: #92400e; padding: 0.2rem 1rem; border-radius: 30px; font-size: 0.8rem; border: 1px dashed #d97706; }
        .query-box { background: #f1f5f9; padding: 0.8rem; border-radius: 12px; font-family: monospace; font-size: 0.85rem; margin: 0.8rem 0; color: #b45309; }
        .note { background: #fef9e7; padding: 1rem; border-radius: 12px; margin: 1rem 0; border-left: 4px solid #fbbf24; }
    </style>
</head>
<body>

<div class="admin-panel">
    <h1><i class="fas fa-user-shield"></i> Admin Panel</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
    
    <div class="note">
        <i class="fas fa-exclamation-triangle" style="color:#d97706;"></i> 
        <strong>Admin SQL Injection Lab:</strong> Search for users using the vulnerable search below.
    </div>

    <!-- ============================================================ -->
    <!-- ===== SQL INJECTION VULNERABILITY #3: Admin Search ===== -->
    <!-- ============================================================ -->
    <h3><i class="fas fa-search"></i> Search Users</h3>
    <form method="GET" class="search-form">
        <input type="text" name="admin_search" placeholder="Search by username..." value="<?php echo isset($_GET['admin_search']) ? htmlspecialchars($_GET['admin_search']) : ''; ?>">
        <button type="submit"><i class="fas fa-search"></i> Search</button>
    </form>

    <?php
    if (isset($_GET['admin_search']) && !empty($_GET['admin_search'])) {
        $search = $_GET['admin_search'];  // UNSAFE - direct user input
        
        // ============================================================
        // VULNERABILITY: SQL Injection in Admin Search
        // ============================================================
        $query = "SELECT * FROM users WHERE username LIKE '%$search%'";
        // ============================================================
        
        echo '<div class="query-box">';
        echo '🔍 Query: ' . htmlspecialchars($query);
        echo '</div>';
        
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            echo '<table>';
            echo '<tr><th>ID</th><th>Username</th><th>Role</th><th>Email</th></tr>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . $row['username'] . '</td>';
                echo '<td>' . $row['role'] . '</td>';
                echo '<td>' . (isset($row['email']) ? $row['email'] : 'N/A') . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<p style="color:#64748b;">No users found.</p>';
        }
    }
    ?>

    <!-- ============================================================ -->
    <!-- ===== UNION-BASED SQL INJECTION DEMO ===== -->
    <!-- ============================================================ -->
    <hr style="margin:2rem 0;border-color:#e2e8f0;">
    
    <h3><i class="fas fa-database"></i> All Users</h3>
    <?php
    $all_users = mysqli_query($conn, "SELECT id, username, role FROM users");
    if ($all_users && mysqli_num_rows($all_users) > 0) {
        echo '<table>';
        echo '<tr><th>ID</th><th>Username</th><th>Role</th></tr>';
        while ($row = mysqli_fetch_assoc($all_users)) {
            echo '<tr><td>' . $row['id'] . '</td><td>' . $row['username'] . '</td><td>' . $row['role'] . '</td></tr>';
        }
        echo '</table>';
    }
    ?>

    <div style="margin-top:1.5rem;background:#f8fafc;padding:1rem;border-radius:12px;border:1px solid #e2e8f0;">
        <p style="font-size:0.85rem;color:#64748b;">
            <i class="fas fa-info-circle"></i> 
            <strong>Try UNION-based SQLi:</strong> 
            <code style="background:#eef2f6;padding:0.2rem 0.6rem;border-radius:4px;">' UNION SELECT 1,2,3,4 -- </code>
            <br>
            <strong>Try extracting data:</strong>
            <code style="background:#eef2f6;padding:0.2rem 0.6rem;border-radius:4px;">' UNION SELECT 1,username,password,role FROM users -- </code>
        </p>
    </div>

    <a href="dashboard.php" style="display:inline-block;margin-top:1.5rem;color:#0a1e33;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
