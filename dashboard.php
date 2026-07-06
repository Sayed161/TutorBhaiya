<?php
// ============================================================
// FILE: dashboard.php (Beautiful User Dashboard)
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'student';

// Fetch user ID
$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_query = "SELECT id FROM users WHERE username = '$username'";
    $user_res = mysqli_query($conn, $user_query);
    if ($user_res && mysqli_num_rows($user_res) > 0) {
        $user_row = mysqli_fetch_assoc($user_res);
        $user_id = $user_row['id'];
        $_SESSION['user_id'] = $user_id;
    }
}

// Fetch enrolled courses
$enrolled_courses = [];
if ($user_id) {
    $query = "SELECT c.*, e.purchase_date, e.price_paid 
              FROM enrollments e 
              JOIN courses c ON e.course_id = c.id 
              WHERE e.user_id = $user_id 
              ORDER BY e.purchase_date DESC";
    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $enrolled_courses[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TutorBhaiya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e74c3c;
            --primary-hover: #c0392b;
            --secondary: #2c3e50;
            --bg-color: #f8fafc;
            --text-dark: #0f172a;
            --text-gray: #64748b;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            --card-hover: 0 15px 40px rgba(0, 0, 0, 0.08);
            --success: #10b981;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }

        /* ===== NAVBAR ===== */
        .navbar {
            background: #ffffff;
            padding: 1rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 1.5rem;
            color: #000;
        }

        .navbar .logo i {
            color: var(--primary);
            font-size: 1.6rem;
            background: #ffeceb;
            padding: 6px;
            border-radius: 8px;
        }

        .navbar .logo span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-links a {
            color: var(--secondary);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a.active {
            color: var(--primary);
            font-weight: 600;
        }

        .user-badge {
            background: #f1f3f5;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--secondary);
        }

        /* ===== MAIN LAYOUT ===== */
        .container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 2.5rem 2rem;
            flex: 1;
        }

        .dashboard-header {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
            margin-bottom: 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .user-profile-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 64px;
            height: 64px;
            background: #ffeceb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--primary);
            font-weight: 700;
        }

        .user-meta h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--secondary);
        }

        .user-meta span {
            display: inline-block;
            background: #f1f5f9;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.75rem;
            color: var(--text-gray);
            margin-top: 0.2rem;
            text-transform: capitalize;
            font-weight: 600;
        }

        .quick-stats {
            display: flex;
            gap: 1.5rem;
        }

        .stat-card {
            background: #f8fafc;
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-card i {
            color: var(--primary);
            font-size: 1.2rem;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
        }

        .stat-value {
            font-weight: 800;
            font-size: 1.1rem;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--text-gray);
        }

        /* ===== COURSE GRID ===== */
        .section-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--secondary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: var(--primary);
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .course-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-hover);
            border-color: var(--primary);
        }

        .course-card-img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .course-card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .course-card-body h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.4rem;
            line-height: 1.4;
        }

        .course-card-body .category {
            color: var(--text-gray);
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .progress-container {
            margin-top: auto;
            margin-bottom: 1.2rem;
        }

        .progress-label-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-bottom: 0.4rem;
        }

        .progress-bar-bg {
            height: 6px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--success);
            border-radius: 10px;
        }

        .btn-access {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            width: 100%;
            padding: 0.75rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .btn-access:hover {
            background: var(--primary-hover);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            background: white;
            padding: 4rem 2rem;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 1px dashed #cbd5e1;
            text-align: center;
            max-width: 500px;
            margin: 0 auto;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: #cbd5e1;
            margin-bottom: 1.2rem;
        }

        .empty-state h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-gray);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .btn-empty-cta {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-empty-cta:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* ===== FOOTER ===== */
        footer {
            background: #111827;
            color: #f9fafb;
            padding: 4rem 2rem 1rem;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
        }

        .footer-col h5 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.8rem;
        }

        .footer-col ul li a {
            color: #9ca3af;
            transition: color 0.3s ease;
            font-size: 0.95rem;
        }

        .footer-col ul li a:hover {
            color: white;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 1.3rem;
            color: white;
            margin-bottom: 0.5rem;
        }

        .footer-brand i {
            color: var(--primary);
        }

        .footer-brand span {
            color: var(--primary);
        }

        .footer-col p {
            color: #9ca3af;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 36px;
            height: 36px;
            background: #1f2937;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            color: #f9fafb;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 3rem auto 0;
            border-top: 1px solid #1f2937;
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            color: #6b7280;
            font-size: 0.85rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 1.5rem;
            }
            .quick-stats {
                width: 100%;
                flex-direction: column;
                gap: 0.8rem;
            }
            .stat-card {
                width: 100%;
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
        <a href="index.php">Home</a>
        <a href="courses.php">Courses</a>
        <a href="faculty.php">Instructors</a>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="profile.php">Profile</a>
        <?php if($role === 'admin'): ?>
            <a href="admin.php">Admin</a>
        <?php endif; ?>
        <span class="user-badge">
            <i class="fas fa-user-circle"></i>
            <?php echo htmlspecialchars($username); ?>
        </span>
        <a href="logout.php" style="color: #f87171;">Logout</a>
    </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<div class="container">

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="user-profile-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($username, 0, 1)); ?>
            </div>
            <div class="user-meta">
                <h2>Welcome back, <?php echo htmlspecialchars($username); ?>!</h2>
                <span>Role: <?php echo htmlspecialchars($role); ?></span>
            </div>
        </div>

        <div class="quick-stats">
            <div class="stat-card">
                <i class="fas fa-book-reader"></i>
                <div class="stat-info">
                    <span class="stat-value"><?php echo count($enrolled_courses); ?></span>
                    <span class="stat-label">Enrolled Courses</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-certificate"></i>
                <div class="stat-info">
                    <span class="stat-value"><?php echo count($enrolled_courses) > 0 ? '1' : '0'; ?></span>
                    <span class="stat-label">Certificates Earned</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrolled Courses -->
    <div style="margin-bottom: 2rem;">
        <h3 class="section-title"><i class="fas fa-graduation-cap"></i> My Enrolled Courses</h3>
        
        <?php if (count($enrolled_courses) > 0): ?>
            <div class="course-grid">
                <?php foreach ($enrolled_courses as $course): 
                    // Simulate progress percentage dynamically based on course ID
                    $progress = ($course['id'] * 13) % 45 + 20; 
                    ?>
                    <div class="course-card">
                        <img src="assets/course<?php echo (($course['id'] - 1) % 6) + 1; ?>.jpg" alt="<?php echo htmlspecialchars($course['title']); ?>" class="course-card-img">
                        <div class="course-card-body">
                            <span class="category"><?php echo htmlspecialchars($course['category'] ? $course['category'] : 'General'); ?></span>
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            
                            <div class="progress-container">
                                <div class="progress-label-row">
                                    <span>Progress</span>
                                    <strong><?php echo $progress; ?>%</strong>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill" style="width: <?php echo $progress; ?>%;"></div>
                                </div>
                            </div>
                            
                            <a href="course_details.php?id=<?php echo $course['id']; ?>" class="btn-access">
                                <i class="fas fa-play-circle"></i> Continue Learning
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>No courses enrolled yet</h3>
                <p>You haven't purchased or enrolled in any courses. Explore our courses to start your learning journey.</p>
                <a href="courses.php" class="btn-empty-cta">
                    <i class="fas fa-search"></i> Browse Courses
                </a>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-container">
        <div>
            <div class="footer-brand">
                <i class="fas fa-graduation-cap"></i>
                Tutor<span>Bhaiya</span>
            </div>
            <p>Empowering the next generation of learners with high-quality, accessible education.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h5>Platform</h5>
            <ul>
                <li><a href="courses.php">All Courses</a></li>
                <li><a href="faculty.php">Instructors</a></li>
                <li><a href="#">Pricing</a></li>
                <li><a href="#">Reviews</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Company</h5>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Press</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Support</h5>
            <ul>
                <li><a href="#">Help Center</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <span>&copy; 2026 TutorBhaiya. All rights reserved.</span>
        <span>Made with <i class="fas fa-heart" style="color: var(--primary);"></i> for learners</span>
    </div>
</footer>

</body>
</html>
