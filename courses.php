<?php
// ============================================================
// FILE: courses.php (Course Listing with SQLi)
// ============================================================
// This demonstrates SQL injection in a course search
// ============================================================
include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses - TutorBhaiya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f9; padding: 2rem; }
        .container { max-width: 1000px; margin: 0 auto; }
        .course-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            margin: 1rem 0;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .course-card h3 { color: #0a1e33; }
        .course-card .category { color: #64748b; font-size: 0.9rem; }
        .search-box {
            display: flex;
            gap: 0.8rem;
            margin: 1.5rem 0;
            flex-wrap: wrap;
        }
        .search-box input { flex: 1; padding: 0.8rem 1rem; border: 1px solid #d1d9e6; border-radius: 30px; }
        .search-box button { background: #0a1e33; color: white; border: none; padding: 0.8rem 2rem; border-radius: 30px; cursor: pointer; }
        .vuln-badge { background: #fef3c7; color: #92400e; padding: 0.2rem 1rem; border-radius: 30px; font-size: 0.8rem; border: 1px dashed #d97706; }
        .query-box { background: #f1f5f9; padding: 0.8rem; border-radius: 12px; font-family: monospace; font-size: 0.85rem; margin: 0.8rem 0; color: #b45309; }
        a.back { display: inline-block; margin-top: 1.5rem; color: #0a1e33; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fas fa-book" style="color:#fbbf24;"></i> Courses</h1>
    <p style="color:#64748b;">Browse our available courses</p>

    <!-- ============================================================ -->
    <!-- ===== SQL INJECTION VULNERABILITY #4: Course Search ===== -->
    <!-- ============================================================ -->
    <div style="background:white;border-radius:24px;padding:2rem;margin:1.5rem 0;border:1px solid #e2e8f0;">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; align-items:center;">
            <h3><i class="fas fa-search"></i> Search Courses</h3>
            <span class="vuln-badge"><i class="fas fa-exclamation-triangle"></i> SQLi Vulnerable</span>
        </div>
        
        <form method="GET" class="search-box">
            <input type="text" name="course_search" placeholder="Search by course title..." value="<?php echo isset($_GET['course_search']) ? htmlspecialchars($_GET['course_search']) : ''; ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>

        <?php
        if (isset($_GET['course_search']) && !empty($_GET['course_search'])) {
            $search = $_GET['course_search'];  // UNSAFE - direct user input
            
            // ============================================================
            // VULNERABILITY: SQL Injection in Course Search
            // ============================================================
            $query = "SELECT * FROM courses WHERE title LIKE '%$search%' OR category LIKE '%$search%'";
            // ============================================================
            
            echo '<div class="query-box">';
            echo '🔍 Query: ' . htmlspecialchars($query);
            echo '</div>';
            
            $result = mysqli_query($conn, $query);
            
            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="course-card">';
                        echo '<h3>' . $row['title'] . '</h3>';
                        echo '<div class="category"><i class="fas fa-tag"></i> ' . $row['category'] . '</div>';
                        echo '<p style="margin-top:0.5rem;color:#64748b;">Instructor ID: ' . $row['instructor_id'] . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="color:#64748b;">No courses found.</p>';
                }
            } else {
                echo '<div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:0.8rem 1.2rem;margin-top:1rem;font-family:monospace;font-size:0.85rem;color:#991b1b;"><i class="fas fa-bug"></i> <strong>SQL Error:</strong> ' . mysqli_error($conn) . '</div>';
            }
        }
        ?>

        <div style="background:#fef9e7;border:1px solid #fcd34d;border-radius:16px;padding:0.8rem 1.2rem;margin-top:1rem;">
            <p style="font-size:0.85rem;color:#78350f;">
                <i class="fas fa-lightbulb" style="color:#d97706;"></i> 
                <strong>Try:</strong> 
                <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:4px;">' OR '1'='1</code>
                <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:4px;">' UNION SELECT 1,2,3,4 -- </code>
            </p>
        </div>
    </div>

    <a href="index.php" class="back"><i class="fas fa-arrow-left"></i> Back to Home</a>
</div>

</body>
</html>
