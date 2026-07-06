<?php
// ============================================================
// FILE: course_details.php (Beautiful Course Details)
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: courses.php");
    exit;
}

$course_id = intval($_GET['id']);

// Fetch course details along with instructor information
$query = "SELECT c.*, f.name AS instructor_name, f.designation AS instructor_designation 
          FROM courses c 
          LEFT JOIN faculty f ON c.instructor_id = f.id 
          WHERE c.id = $course_id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: courses.php");
    exit;
}

$course = mysqli_fetch_assoc($result);

// Check if user is logged in and if they have enrolled in this course
$is_enrolled = false;
$user_id = null;

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    
    // Get user id if not in session
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        $user_query = "SELECT id FROM users WHERE username = '$username'";
        $user_res = mysqli_query($conn, $user_query);
        if ($user_res && mysqli_num_rows($user_res) > 0) {
            $user_row = mysqli_fetch_assoc($user_res);
            $user_id = $user_row['id'];
            $_SESSION['user_id'] = $user_id; // Set in session for future use
        }
    }

    if ($user_id) {
        $enroll_query = "SELECT id FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
        $enroll_res = mysqli_query($conn, $enroll_query);
        if ($enroll_res && mysqli_num_rows($enroll_res) > 0) {
            $is_enrolled = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - TutorBhaiya</title>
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

        .btn-nav {
            background: var(--primary);
            color: white !important;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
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

        /* ===== BREADCRUMB ===== */
        .breadcrumb-container {
            max-width: 1200px;
            width: 100%;
            margin: 1.5rem auto 0;
            padding: 0 2rem;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--text-gray);
        }

        .breadcrumb a:hover {
            color: var(--primary);
        }

        .breadcrumb i {
            font-size: 0.75rem;
        }

        /* ===== MAIN LAYOUT ===== */
        .container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2.5rem;
            flex: 1;
        }

        /* ===== LEFT COLUMN: DETAILS ===== */
        .details-main {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }

        .course-hero-block {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .category-badge {
            display: inline-block;
            background: #ffeceb;
            color: var(--primary);
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            align-self: flex-start;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .course-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            color: var(--secondary);
        }

        .course-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            color: #f59e0b;
        }

        .course-rating span {
            color: var(--text-gray);
        }

        .section-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        .course-desc {
            color: #334155;
            font-size: 1.05rem;
            line-height: 1.7;
        }

        /* WHAT YOU WILL LEARN GRID */
        .objectives-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
        }

        .objective-item {
            display: flex;
            gap: 10px;
            font-size: 0.95rem;
            color: #334155;
            line-height: 1.5;
        }

        .objective-item i {
            color: var(--success);
            font-size: 1.1rem;
            margin-top: 2px;
        }

        /* ROADMAP TIMELINE */
        .timeline {
            position: relative;
            padding-left: 2rem;
            margin-top: 1.5rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -2rem;
            top: 4px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: white;
            border: 3px solid var(--primary);
            z-index: 1;
        }

        .timeline-content {
            background: #f8fafc;
            padding: 1.2rem;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .timeline-content:hover {
            transform: translateX(4px);
            background: #f1f5f9;
        }

        .timeline-phase {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.85rem;
            text-transform: uppercase;
            margin-bottom: 0.3rem;
            letter-spacing: 0.5px;
        }

        .timeline-title {
            font-weight: 700;
            color: var(--secondary);
            font-size: 1.05rem;
        }

        /* INSTRUCTOR PROFILE */
        .instructor-profile {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .instructor-photo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            overflow: hidden;
            background: #ffeceb;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .instructor-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .instructor-details h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--secondary);
        }

        .instructor-details p {
            color: var(--text-gray);
            font-size: 0.95rem;
            margin: 0.2rem 0 0.5rem 0;
        }

        .instructor-details .bio {
            color: #334155;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* ===== RIGHT COLUMN: PURCHASE CARD ===== */
        .purchase-sidebar {
            position: sticky;
            top: 5rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .purchase-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
        }

        .purchase-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .purchase-card-body {
            padding: 1.8rem;
        }

        .price-row {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .price-label {
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .price-value {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .btn-cta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.2);
            border: none;
        }

        .btn-buy {
            background: var(--primary);
            color: white;
        }

        .btn-buy:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
        }

        .btn-enrolled {
            background: var(--success);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .btn-enrolled:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-login {
            background: var(--secondary);
            color: white;
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.2);
        }

        .btn-login:hover {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.3);
        }

        .course-perks {
            margin-top: 1.5rem;
            border-top: 1px solid #f1f5f9;
            padding-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .perk-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: #334155;
        }

        .perk-item i {
            color: var(--primary);
            width: 16px;
            font-size: 0.9rem;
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
        @media (max-width: 900px) {
            .container {
                grid-template-columns: 1fr;
            }
            .purchase-sidebar {
                position: relative;
                top: 0;
            }
            .course-title {
                font-size: 2rem;
            }
        }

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
            .objectives-grid {
                grid-template-columns: 1fr;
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
        <?php if(isset($_SESSION['username'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <span class="user-badge">
                <i class="fas fa-user-circle"></i>
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </span>
            <a href="logout.php" style="color: #f87171;">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php" class="btn-nav">Get Started</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ===== BREADCRUMB ===== -->
<div class="breadcrumb-container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <i class="fas fa-chevron-right"></i>
        <a href="courses.php">Courses</a>
        <i class="fas fa-chevron-right"></i>
        <span>Course Details</span>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="container">
    <!-- LEFT: DETAILS -->
    <div class="details-main">
        <div class="course-hero-block">
            <span class="category-badge"><?php echo htmlspecialchars($course['category'] ? $course['category'] : 'General'); ?></span>
            <h1 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h1>
            <div class="course-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <strong>4.7</strong>
                <span>(1,240 students enrolled)</span>
            </div>
        </div>

        <!-- Description -->
        <div class="section-card">
            <h3 class="section-title"><i class="fas fa-info-circle"></i> Course Description</h3>
            <p class="course-desc">
                <?php echo nl2br(htmlspecialchars($course['description'] ? $course['description'] : 'No description available for this course yet. Check back soon for details!')); ?>
            </p>
        </div>

        <!-- Objectives -->
        <div class="section-card">
            <h3 class="section-title"><i class="fas fa-check-circle"></i> What You Will Learn</h3>
            <div class="objectives-grid">
                <?php 
                $objectives = array_filter(explode("\n", $course['what_learn'] ? $course['what_learn'] : ''));
                if (count($objectives) > 0):
                    foreach ($objectives as $obj): ?>
                        <div class="objective-item">
                            <i class="fas fa-check"></i>
                            <span><?php echo htmlspecialchars(trim($obj)); ?></span>
                        </div>
                    <?php endforeach;
                else: ?>
                    <div class="objective-item"><i class="fas fa-check"></i><span>Fundamental core concepts and terms</span></div>
                    <div class="objective-item"><i class="fas fa-check"></i><span>Practical techniques & real-world tasks</span></div>
                    <div class="objective-item"><i class="fas fa-check"></i><span>Problem-solving methods & diagnostics</span></div>
                    <div class="objective-item"><i class="fas fa-check"></i><span>Tips, best practices & workflow steps</span></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Roadmap -->
        <div class="section-card">
            <h3 class="section-title"><i class="fas fa-map-signs"></i> Learning Roadmap</h3>
            <div class="timeline">
                <?php 
                $roadmap_steps = array_filter(explode("\n", $course['roadmap'] ? $course['roadmap'] : ''));
                if (count($roadmap_steps) > 0):
                    $phase = 1;
                    foreach ($roadmap_steps as $step):
                        // Check if it has a colon separating Title and Subtitle or prefix
                        $step_parts = explode(":", $step, 2);
                        $title = count($step_parts) > 1 ? trim($step_parts[1]) : trim($step_parts[0]);
                        $phase_label = count($step_parts) > 1 ? trim($step_parts[0]) : "Phase " . $phase;
                        ?>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-phase"><?php echo htmlspecialchars($phase_label); ?></div>
                                <div class="timeline-title"><?php echo htmlspecialchars($title); ?></div>
                            </div>
                        </div>
                        <?php 
                        $phase++;
                    endforeach;
                else: ?>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-phase">Phase 1</div>
                            <div class="timeline-title">Foundations & Basic Syntax</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-phase">Phase 2</div>
                            <div class="timeline-title">Core Implementation & Projects</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-phase">Phase 3</div>
                            <div class="timeline-title">Advanced Applications & Capstone</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Instructor -->
        <div class="section-card">
            <h3 class="section-title"><i class="fas fa-user-tie"></i> Meet Your Instructor</h3>
            <div class="instructor-profile">
                <div class="instructor-photo">
                    <img src="assets/instructor<?php echo (($course['instructor_id'] - 1) % 3) + 1; ?>.jpg" alt="<?php echo htmlspecialchars($course['instructor_name'] ? $course['instructor_name'] : 'Tutor'); ?>">
                </div>
                <div class="instructor-details">
                    <h4><?php echo htmlspecialchars($course['instructor_name'] ? $course['instructor_name'] : 'Expert Instructor'); ?></h4>
                    <p><?php echo htmlspecialchars($course['instructor_designation'] ? $course['instructor_designation'] : 'Lead Educator, TutorBhaiya'); ?></p>
                    <div class="bio">
                        Highly rated and passionate instructor dedicated to making learning interactive, accessible, and structured for absolute beginners and advanced professionals.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: STICKY CARD -->
    <div class="purchase-sidebar">
        <div class="purchase-card">
            <img src="assets/course<?php echo (($course['id'] - 1) % 6) + 1; ?>.jpg" alt="Course Cover Image" class="purchase-card-img">
            <div class="purchase-card-body">
                <div class="price-row">
                    <span class="price-label">Price:</span>
                    <span class="price-value">$<?php echo number_format($course['price'], 2); ?></span>
                </div>

                <?php if ($is_enrolled): ?>
                    <a href="dashboard.php" class="btn-cta btn-enrolled">
                        <i class="fas fa-check-circle"></i> Enrolled (Go to Dashboard)
                    </a>
                <?php elseif (isset($_SESSION['username'])): ?>
                    <a href="checkout.php?course_id=<?php echo $course['id']; ?>" class="btn-cta btn-buy">
                        <i class="fas fa-shopping-cart"></i> Buy Course Now
                    </a>
                <?php else: ?>
                    <a href="login.php?redirect=course_details.php?id=<?php echo $course['id']; ?>" class="btn-cta btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login to Buy Course
                    </a>
                <?php endif; ?>

                <div class="course-perks">
                    <div class="perk-item">
                        <i class="fas fa-video"></i>
                        <span>12 Weeks Live & Recorded Classes</span>
                    </div>
                    <div class="perk-item">
                        <i class="fas fa-infinity"></i>
                        <span>Lifetime Access to Materials</span>
                    </div>
                    <div class="perk-item">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Access on Mobile and Desktop</span>
                    </div>
                    <div class="perk-item">
                        <i class="fas fa-certificate"></i>
                        <span>Certificate of Completion</span>
                    </div>
                </div>
            </div>
        </div>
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
