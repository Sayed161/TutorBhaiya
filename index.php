<?php
// ============================================================
// FILE: index.php (Main Landing Page with SQLi)
// ============================================================
// TutorBhaiya - Learning Management System
// Contains multiple SQL injection vulnerabilities
// ============================================================
include 'config/database.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TutorBhaiya · Learn & Grow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f9; color: #1e293b; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        .navbar {
            background: #0a1e33;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .logo { color: #fff; font-size: 1.8rem; font-weight: 700; }
        .logo i { color: #fbbf24; margin-right: 8px; }
        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: 500;
        }
        .nav-links a:hover { color: #fbbf24; }
        .btn-nav {
            background: #fbbf24;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            font-weight: 600;
            color: #0a1e33;
            cursor: pointer;
        }
        
        .hero {
            background: linear-gradient(135deg, #0a1e33, #1a3a5e);
            color: white;
            padding: 4rem 0;
            text-align: center;
        }
        .hero h1 { font-size: 3rem; }
        .hero h1 span { color: #fbbf24; }
        .hero p { font-size: 1.2rem; opacity: 0.9; margin: 1rem 0; }
        .stats { display: flex; justify-content: center; gap: 3rem; flex-wrap: wrap; margin: 2rem 0; }
        .stats .num { font-size: 2.2rem; font-weight: 700; color: #fbbf24; }
        .stats .label { font-size: 0.9rem; opacity: 0.8; }
        
        .section-title {
            font-size: 2rem;
            margin: 2.5rem 0 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: #fbbf24; }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card {
            background: white;
            padding: 1.8rem;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: 0.2s;
        }
        .card:hover { transform: translateY(-4px); }
        .card i { font-size: 2.2rem; color: #0a1e33; margin-bottom: 0.8rem; }
        .card h3 { margin-bottom: 0.3rem; }
        .card p { color: #64748b; }
        
        .vuln-section {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            margin: 2.5rem 0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            border: 1px solid #e9edf4;
        }
        .search-box {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin: 1.2rem 0;
        }
        .search-box input {
            flex: 1;
            min-width: 200px;
            padding: 0.8rem 1.2rem;
            border: 1px solid #d1d9e6;
            border-radius: 40px;
            font-size: 1rem;
            outline: none;
        }
        .search-box input:focus { border-color: #fbbf24; }
        .search-box button {
            background: #0a1e33;
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
        }
        .search-box button:hover { background: #1a3a5e; }
        
        .result-item {
            background: #f8faff;
            padding: 1rem 1.5rem;
            border-radius: 14px;
            border-left: 5px solid #fbbf24;
            margin: 0.6rem 0;
        }
        .vuln-badge {
            background: #fef3c7;
            color: #92400e;
            padding: 0.3rem 1.2rem;
            border-radius: 40px;
            font-size: 0.8rem;
            display: inline-block;
            border: 1px dashed #d97706;
        }
        .vuln-badge i { margin-right: 6px; }
        
        footer {
            text-align: center;
            padding: 2rem 0;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            margin-top: 2rem;
        }
        @media (max-width: 700px) {
            .hero h1 { font-size: 2.2rem; }
            .navbar { flex-direction: column; }
            .nav-links { display: flex; flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo"><i class="fas fa-graduation-cap"></i> TutorBhaiya</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="courses.php">Courses</a>
        <a href="faculty.php">Faculty</a>
        <a href="login.php"><i class="fas fa-user"></i> Login</a>
        <?php if(isset($_SESSION['username'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
        <button class="btn-nav">Get Started</button>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Learn with <span>TutorBhaiya</span></h1>
        <p>Live classes · HD recordings · smart exams · doubt support</p>
        <div class="stats">
            <div><div class="num">50K+</div><div class="label">Active Learners</div></div>
            <div><div class="num">200+</div><div class="label">Expert Courses</div></div>
            <div><div class="num">92%</div><div class="label">Placement Rate</div></div>
        </div>
    </div>
</section>

<div class="container">

    <div class="section-title"><i class="fas fa-cogs"></i> What Online Students Get</div>
    <div class="card-grid">
        <div class="card"><i class="fas fa-video"></i><h3>Live Classes</h3><p>Interactive sessions with expert faculty</p></div>
        <div class="card"><i class="fas fa-play-circle"></i><h3>HD Recordings</h3><p>Watch anytime, anywhere</p></div>
        <div class="card"><i class="fas fa-brain"></i><h3>Smart Exams</h3><p>AI-powered tests & performance insights</p></div>
        <div class="card"><i class="fas fa-headset"></i><h3>Doubt Support</h3><p>24/7 assistance for your queries</p></div>
    </div>

    <!-- ============================================================ -->
    <!-- ===== SQL INJECTION VULNERABILITY #1: Integer-based ===== -->
    <!-- ============================================================ -->
    <div class="vuln-section">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; align-items:center;">
            <h2 style="font-size:1.8rem;"><i class="fas fa-chalkboard-teacher" style="color:#fbbf24;"></i> Faculty Directory</h2>
            <span class="vuln-badge"><i class="fas fa-exclamation-triangle"></i> SQLi Vulnerable</span>
        </div>
        <p style="color:#64748b; margin-top:0.2rem;">Search faculty by ID — <strong>Try: <code style="background:#eef2f6;padding:0.2rem 0.6rem;border-radius:8px;">1 OR 1=1</code></strong></p>

        <form method="GET" action="" class="search-box">
            <input type="text" name="id" placeholder="Enter faculty ID..." value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>

        <?php
        // ============================================================
        // VULNERABILITY: Integer-based SQL Injection
        // No sanitization, direct concatenation
        // ============================================================
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = $_GET['id'];  // UNSAFE - direct user input
            
            // --- VULNERABLE QUERY (Integer-based) ---
            $query = "SELECT * FROM faculty WHERE id = $id";
            // ==========================================
            
            echo '<div style="background:#f1f5f9;padding:0.8rem 1.2rem;border-radius:12px;font-family:monospace;font-size:0.85rem;margin:0.8rem 0;">';
            echo '<span style="color:#b45309;">🔍 Query:</span> ' . htmlspecialchars($query);
            echo '</div>';
            
            $result = mysqli_query($conn, $query);
            
            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    echo '<div style="margin-top:1.2rem;">';
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="result-item">';
                        echo '<strong>ID:</strong> ' . $row['id'] . ' &nbsp;|&nbsp; ';
                        echo '<strong>Name:</strong> ' . $row['name'] . ' &nbsp;|&nbsp; ';
                        echo '<strong>Designation:</strong> ' . $row['designation'];
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo '<p style="color:#64748b; margin-top:1rem;"><i class="fas fa-info-circle"></i> No faculty members found.</p>';
                }
            } else {
                echo '<div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:0.8rem 1.2rem;margin-top:1rem;font-family:monospace;font-size:0.85rem;color:#991b1b;"><i class="fas fa-bug"></i> <strong>SQL Error:</strong> ' . mysqli_error($conn) . '</div>';
            }
        }
        ?>

        <div style="background:#fef9e7;border:1px solid #fcd34d;border-radius:16px;padding:1rem 1.5rem;margin-top:1.5rem;">
            <p style="font-size:0.9rem;color:#78350f;"><i class="fas fa-lightbulb" style="color:#d97706;"></i> <strong>SQLi Payloads to try:</strong></p>
            <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">1 OR 1=1</code>
            <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">1 UNION SELECT 1,2,3</code>
            <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">1 AND 1=2</code>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- ===== SQL INJECTION VULNERABILITY #2: String-based ===== -->
    <!-- ============================================================ -->
    <div class="vuln-section">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; align-items:center;">
            <h2 style="font-size:1.8rem;"><i class="fas fa-users" style="color:#fbbf24;"></i> Student Directory</h2>
            <span class="vuln-badge"><i class="fas fa-exclamation-triangle"></i> SQLi Vulnerable</span>
        </div>
        <p style="color:#64748b; margin-top:0.2rem;">Search students by name — <strong>Try: <code style="background:#eef2f6;padding:0.2rem 0.6rem;border-radius:8px;">' OR '1'='1</code></strong></p>

        <form method="GET" action="" class="search-box">
            <input type="text" name="student" placeholder="Enter student name..." value="<?php echo isset($_GET['student']) ? htmlspecialchars($_GET['student']) : ''; ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>

        <?php
        // ============================================================
        // VULNERABILITY: String-based SQL Injection
        // No escaping, direct concatenation with quotes
        // ============================================================
        if (isset($_GET['student']) && !empty($_GET['student'])) {
            $student = $_GET['student'];  // UNSAFE - direct user input
            
            // --- VULNERABLE QUERY (String-based) ---
            $query = "SELECT * FROM students WHERE name LIKE '%$student%'";
            // ==========================================
            
            echo '<div style="background:#f1f5f9;padding:0.8rem 1.2rem;border-radius:12px;font-family:monospace;font-size:0.85rem;margin:0.8rem 0;">';
            echo '<span style="color:#b45309;">🔍 Query:</span> ' . htmlspecialchars($query);
            echo '</div>';
            
            $result = mysqli_query($conn, $query);
            
            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    echo '<div style="margin-top:1.2rem;">';
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="result-item">';
                        echo '<strong>ID:</strong> ' . $row['id'] . ' &nbsp;|&nbsp; ';
                        echo '<strong>Name:</strong> ' . $row['name'] . ' &nbsp;|&nbsp; ';
                        echo '<strong>Course:</strong> ' . $row['course'] . ' &nbsp;|&nbsp; ';
                        echo '<strong>Email:</strong> ' . $row['email'];
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo '<p style="color:#64748b; margin-top:1rem;"><i class="fas fa-info-circle"></i> No students found.</p>';
                }
            } else {
                echo '<div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:0.8rem 1.2rem;margin-top:1rem;font-family:monospace;font-size:0.85rem;color:#991b1b;"><i class="fas fa-bug"></i> <strong>SQL Error:</strong> ' . mysqli_error($conn) . '</div>';
            }
        }
        ?>

        <div style="background:#fef9e7;border:1px solid #fcd34d;border-radius:16px;padding:1rem 1.5rem;margin-top:1.5rem;">
            <p style="font-size:0.9rem;color:#78350f;"><i class="fas fa-lightbulb" style="color:#d97706;"></i> <strong>String-based SQLi Payloads:</strong></p>
            <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">' OR '1'='1</code>
            <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">admin' -- </code>
            <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">' UNION SELECT 1,2,3,4 -- </code>
        </div>
    </div>

</div>

<footer>
    <div style="display:flex; justify-content:center; gap:2rem; flex-wrap:wrap; margin-bottom:1rem;">
        <span><i class="fas fa-graduation-cap"></i> 50K+ Learners</span>
        <span><i class="fas fa-certificate"></i> 15K+ Certificates</span>
        <span><i class="fas fa-rocket"></i> 92% Placement</span>
    </div>
    <p>&copy; 2026 TutorBhaiya · Built for Cybersecurity Lab · <span style="color:#b45309;">SQL Injection Demo</span></p>
</footer>

</body>
</html>
