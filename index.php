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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }
        body {
            background: #f0f4f9;
            color: #1e293b;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: #0a1e33;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        .navbar .logo {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar .logo i {
            color: #fbbf24;
            font-size: 2rem;
        }
        .navbar .logo span {
            color: #fbbf24;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .nav-links a:hover {
            color: #fbbf24;
            background: rgba(251, 191, 36, 0.1);
        }
        .nav-links a.active {
            color: #0a1e33;
            background: #fbbf24;
        }
        .nav-links a.active:hover {
            background: #fcd34d;
        }
        .nav-links .btn-nav {
            background: #fbbf24;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            font-weight: 600;
            color: #0a1e33;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .nav-links .btn-nav:hover {
            background: #fcd34d;
            transform: translateY(-2px);
        }
        .nav-links .user-badge {
            background: rgba(251, 191, 36, 0.15);
            color: #fbbf24;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(251, 191, 36, 0.2);
        }
        .nav-links .user-badge i {
            font-size: 0.9rem;
        }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, #0a1e33 0%, #1a3a5e 50%, #2a4a6e 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(251, 191, 36, 0.05) 0%, transparent 50%);
            animation: heroGlow 10s ease-in-out infinite alternate;
        }
        @keyframes heroGlow {
            0% { transform: translate(0, 0); }
            100% { transform: translate(10%, 10%); }
        }
        .hero .container {
            position: relative;
            z-index: 1;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -1px;
        }
        .hero h1 span {
            color: #fbbf24;
            position: relative;
        }
        .hero h1 span::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 0;
            right: 0;
            height: 4px;
            background: #fbbf24;
            border-radius: 4px;
        }
        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin: 1rem 0;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        .stats {
            display: flex;
            justify-content: center;
            gap: 4rem;
            flex-wrap: wrap;
            margin: 2.5rem 0;
        }
        .stats .stat-item {
            text-align: center;
        }
        .stats .num {
            font-size: 2.8rem;
            font-weight: 800;
            color: #fbbf24;
            display: block;
        }
        .stats .label {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 0.2rem;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-title {
            font-size: 2rem;
            margin: 2.5rem 0 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
        }
        .section-title i {
            color: #fbbf24;
            font-size: 1.8rem;
        }

        /* ===== CARDS ===== */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            text-align: center;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        }
        .card i {
            font-size: 2.5rem;
            color: #0a1e33;
            margin-bottom: 0.8rem;
            background: #f0f4f9;
            padding: 0.8rem;
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        .card:hover i {
            background: #fbbf24;
            color: #0a1e33;
            transform: scale(1.05);
        }
        .card h3 {
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }
        .card p {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* ===== VULN SECTION ===== */
        .vuln-section {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            margin: 2.5rem 0;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #e9edf4;
            transition: all 0.3s ease;
        }
        .vuln-section:hover {
            border-color: #fbbf24;
        }
        .vuln-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .vuln-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .vuln-header h2 i {
            color: #fbbf24;
        }

        .vuln-badge {
            background: #fef3c7;
            color: #92400e;
            padding: 0.3rem 1.2rem;
            border-radius: 40px;
            font-size: 0.8rem;
            display: inline-block;
            border: 1px dashed #d97706;
            font-weight: 600;
        }
        .vuln-badge i {
            margin-right: 6px;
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
            border: 2px solid #d1d9e6;
            border-radius: 40px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
            background: #f8fafc;
        }
        .search-box input:focus {
            border-color: #fbbf24;
            box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.15);
            background: white;
        }
        .search-box button {
            background: #0a1e33;
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .search-box button:hover {
            background: #1a3a5e;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(10, 30, 51, 0.2);
        }

        .result-item {
            background: #f8faff;
            padding: 1rem 1.5rem;
            border-radius: 14px;
            border-left: 5px solid #fbbf24;
            margin: 0.6rem 0;
            transition: all 0.3s ease;
        }
        .result-item:hover {
            background: #fef9e7;
            transform: translateX(4px);
        }

        .query-box {
            background: #f1f5f9;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            margin: 0.8rem 0;
            color: #b45309;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }
        .query-box i {
            margin-right: 6px;
        }

        .payload-section {
            background: #fef9e7;
            border: 1px solid #fcd34d;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-top: 1.5rem;
        }
        .payload-section p {
            font-size: 0.9rem;
            color: #78350f;
            font-weight: 500;
        }
        .payload-section code {
            background: #fef3c7;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            display: inline-block;
            margin: 0.2rem;
            font-size: 0.85rem;
            border: 1px solid #fcd34d;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .payload-section code:hover {
            background: #fbbf24;
            transform: scale(1.02);
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 2.5rem 0;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            margin-top: 2rem;
            background: white;
            border-radius: 24px 24px 0 0;
        }
        footer .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }
        footer .footer-links span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        footer .footer-links i {
            color: #fbbf24;
        }
        footer .security-badge {
            display: inline-block;
            background: #fef3c7;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            color: #92400e;
            border: 1px dashed #d97706;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
            }
            .nav-links {
                justify-content: center;
                gap: 0.3rem;
            }
            .nav-links a {
                padding: 0.4rem 0.8rem;
                font-size: 0.85rem;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .stats {
                gap: 2rem;
            }
            .stats .num {
                font-size: 2rem;
            }
            .vuln-section {
                padding: 1.5rem;
            }
            .section-title {
                font-size: 1.5rem;
            }
        }
        @media (max-width: 480px) {
            .container {
                padding: 0 12px;
            }
            .card-grid {
                grid-template-columns: 1fr;
            }
            .search-box input {
                min-width: 100%;
            }
            .search-box button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
    <a href="index.php" class="logo">
        <i class="fas fa-graduation-cap"></i>
        Tutor<span>Bhaiya</span>
    </a>
    <div class="nav-links">
        <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
        <a href="courses.php"><i class="fas fa-book"></i> Courses</a>
        <a href="faculty.php"><i class="fas fa-chalkboard-teacher"></i> Faculty</a>
        <?php if(isset($_SESSION['username'])): ?>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php"><i class="fas fa-user-shield"></i> Admin</a>
            <?php endif; ?>
            <span class="user-badge">
                <i class="fas fa-user-circle"></i>
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </span>
            <a href="logout.php" style="color: #f87171;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php else: ?>
            <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            <button class="btn-nav">Get Started</button>
        <?php endif; ?>
    </div>
</nav>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container">
        <h1>Learn with <span>TutorBhaiya</span></h1>
        <p>Live classes · HD recordings · smart exams · doubt support — all in one platform.</p>
        <div class="stats">
            <div class="stat-item">
                <span class="num">50K+</span>
                <span class="label">Active Learners</span>
            </div>
            <div class="stat-item">
                <span class="num">200+</span>
                <span class="label">Expert Courses</span>
            </div>
            <div class="stat-item">
                <span class="num">92%</span>
                <span class="label">Placement Rate</span>
            </div>
        </div>
    </div>
</section>

<!-- ===== MAIN CONTENT ===== -->
<div class="container">

    <div class="section-title">
        <i class="fas fa-cogs"></i> What Online Students Get
    </div>
    <div class="card-grid">
        <div class="card">
            <i class="fas fa-video"></i>
            <h3>Live Classes</h3>
            <p>Interactive sessions with expert faculty</p>
        </div>
        <div class="card">
            <i class="fas fa-play-circle"></i>
            <h3>HD Recordings</h3>
            <p>Watch anytime, anywhere</p>
        </div>
        <div class="card">
            <i class="fas fa-brain"></i>
            <h3>Smart Exams</h3>
            <p>AI-powered tests & performance insights</p>
        </div>
        <div class="card">
            <i class="fas fa-headset"></i>
            <h3>Doubt Support</h3>
            <p>24/7 assistance for your queries</p>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- ===== SQL INJECTION VULNERABILITY #1: Integer-based ===== -->
    <!-- ============================================================ -->
    <div class="vuln-section">
        <div class="vuln-header">
            <h2><i class="fas fa-chalkboard-teacher"></i> Faculty Directory</h2>
            <span class="vuln-badge"><i class="fas fa-exclamation-triangle"></i> SQLi Vulnerable</span>
        </div>
        <p style="color:#64748b; margin-top:0.2rem;">
            Search faculty by ID — <strong>Try: <code style="background:#eef2f6;padding:0.2rem 0.6rem;border-radius:8px;">1 OR 1=1</code></strong>
        </p>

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
            $id = $_GET['id'];
            $query = "SELECT * FROM faculty WHERE id = $id";
            
            echo '<div class="query-box">';
            echo '<i class="fas fa-database"></i> Query: ' . htmlspecialchars($query);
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

        <div class="payload-section">
            <p><i class="fas fa-lightbulb" style="color:#d97706;"></i> <strong>SQLi Payloads to try:</strong></p>
            <code>1 OR 1=1</code>
            <code>1 UNION SELECT 1,2,3</code>
            <code>1 AND 1=2</code>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- ===== SQL INJECTION VULNERABILITY #2: String-based ===== -->
    <!-- ============================================================ -->
    <div class="vuln-section">
        <div class="vuln-header">
            <h2><i class="fas fa-users"></i> Student Directory</h2>
            <span class="vuln-badge"><i class="fas fa-exclamation-triangle"></i> SQLi Vulnerable</span>
        </div>
        <p style="color:#64748b; margin-top:0.2rem;">
            Search students by name — <strong>Try: <code style="background:#eef2f6;padding:0.2rem 0.6rem;border-radius:8px;">' OR '1'='1</code></strong>
        </p>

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
            $student = $_GET['student'];
            $query = "SELECT * FROM students WHERE name LIKE '%$student%'";
            
            echo '<div class="query-box">';
            echo '<i class="fas fa-database"></i> Query: ' . htmlspecialchars($query);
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

        <div class="payload-section">
            <p><i class="fas fa-lightbulb" style="color:#d97706;"></i> <strong>String-based SQLi Payloads:</strong></p>
            <code>' OR '1'='1</code>
            <code>admin' -- </code>
            <code>' UNION SELECT 1,2,3,4 -- </code>
        </div>
    </div>

</div>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="container">
        <div class="footer-links">
            <span><i class="fas fa-graduation-cap"></i> 50K+ Learners</span>
            <span><i class="fas fa-certificate"></i> 15K+ Certificates</span>
            <span><i class="fas fa-rocket"></i> 92% Placement</span>
            <span><i class="fas fa-shield-alt"></i> Secure Learning</span>
        </div>
        <p style="margin-bottom: 0.5rem;">&copy; 2026 TutorBhaiya · Built for Cybersecurity Lab</p>
        <span class="security-badge"><i class="fas fa-exclamation-triangle"></i> SQL Injection Demo — Educational Purpose Only</span>
    </div>
</footer>

</body>
</html>