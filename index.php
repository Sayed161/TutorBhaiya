<?php
// ============================================================
// FILE: index.php (Redesigned Beautiful Landing Page)
// ============================================================
// TutorBhaiya - Learning Management System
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e74c3c;
            --primary-light: #f1948a;
            --secondary: #2c3e50;
            --bg-color: #f9f9fa;
            --text-dark: #1a1a1a;
            --text-gray: #6b7280;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --card-hover: 0 15px 40px rgba(0, 0, 0, 0.1);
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
            overflow-x: hidden;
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
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(231, 76, 60, 0.3);
            background: #c0392b !important;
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

        /* ===== HERO SECTION ===== */
        .hero {
            padding: 5rem 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #ffffff;
        }

        .hero-container {
            max-width: 1200px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1;
            min-width: 300px;
        }

        .hero-badge {
            display: inline-block;
            background: #fff2f0;
            color: var(--primary);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .hero-content h1 {
            font-size: 3.2rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .hero-content h1 .highlight {
            color: var(--primary);
        }

        .hero-content p {
            font-size: 1.1rem;
            color: var(--text-gray);
            max-width: 450px;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero {
            display: inline-block;
            padding: 0.8rem 2.2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-hero-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
        }

        .btn-hero-secondary {
            background: transparent;
            color: var(--secondary);
            border: 2px solid #e5e7eb;
        }

        .btn-hero-secondary:hover {
            border-color: var(--secondary);
            background: #f8f9fa;
        }

        .hero-image {
            flex: 1;
            min-width: 300px;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .hero-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            object-fit: cover;
        }

        /* ===== TRUSTED PARTNERS ===== */
        .partners {
            background: #ffffff;
            padding: 2rem 2rem;
            text-align: center;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
        }

        .partners p {
            color: var(--text-gray);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .partner-logos {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 3rem;
            opacity: 0.6;
        }

        .partner-logos i {
            font-size: 2.5rem;
            color: var(--secondary);
        }

        /* ===== CARDS SECTION ===== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
        }

        .section-header p {
            color: var(--text-gray);
            margin-top: 0.5rem;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .card {
            background: white;
            padding: 2.5rem 2rem;
            border-radius: 16px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-hover);
            border-color: #f0f0f0;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: #fce9e8;
            color: var(--primary);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.2rem;
        }

        .card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .card p {
            color: var(--text-gray);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* ===== INSTRUCTOR SECTION ===== */
        .instructor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .instructor-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
        }

        .instructor-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover);
        }

        .instructor-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #ffeceb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary);
            font-weight: 600;
            overflow: hidden;
        }

        .instructor-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .instructor-info h4 {
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .instructor-info p {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .instructor-info span {
            display: inline-block;
            background: #f1f3f5;
            font-size: 0.75rem;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            margin-top: 0.3rem;
            color: var(--secondary);
        }

        /* ===== FOOTER ===== */
        footer {
            background: #111827;
            color: #f9fafb;
            padding: 4rem 2rem 1rem;
            margin-top: 2rem;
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

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .hero-image img {
                max-width: 100%;
            }
            .partner-logos {
                gap: 1.5rem;
            }
            .partner-logos i {
                font-size: 2rem;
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

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-fire"></i> Most Trusted Learning Platform
            </div>
            <h1>Learning is the <br><span class="highlight">Smartest Investment</span></h1>
            <p>Master skills in data science, AI, web development, and more with industry-leading instructors.</p>
            <div class="hero-buttons">
                <a href="signup.php" class="btn-hero btn-hero-primary">Start Learning Today</a>
                <a href="#" class="btn-hero btn-hero-secondary">Explore Courses</a>
            </div>
        </div>
        <div class="hero-image">
            <!-- Image from your assets folder -->
            <img src="assets/hero.jpg" alt="Students collaborating">
        </div>
    </div>
</section>

<!-- ===== TRUSTED PARTNERS ===== -->
<section class="partners">
    <p>Trusted by students & professionals from top universities</p>
    <div class="partner-logos">
        <i class="fas fa-university"></i>
        <i class="fas fa-laptop-code"></i>
        <i class="fas fa-chart-line"></i>
        <i class="fas fa-robot"></i>
        <i class="fas fa-cloud"></i>
    </div>
</section>

<!-- ===== FEATURES SECTION ===== -->
<div class="container">
    <div class="section-header">
        <h2>Why TutorBhaiya?</h2>
        <p>Get access to the best learning experience from anywhere.</p>
    </div>

    <div class="card-grid">
        <div class="card">
            <div class="card-icon"><i class="fas fa-video"></i></div>
            <h3>Live Interactive Classes</h3>
            <p>Learn directly from experts in real-time with Q&A sessions.</p>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fas fa-clock"></i></div>
            <h3>Recorded Lectures</h3>
            <p>Access HD recordings of every class, available 24/7 for review.</p>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <h3>Community Support</h3>
            <p>Join a community of learners and get help whenever you need it.</p>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fas fa-certificate"></i></div>
            <h3>Certifications</h3>
            <p>Earn industry-recognized certificates upon course completion.</p>
        </div>
    </div>
</div>

<!-- ===== TOP INSTRUCTORS SECTION ===== -->
<div class="container" style="padding-top: 0;">
    <div class="section-header">
        <h2>Learn from the Best</h2>
        <p>Our instructors are leaders in their fields.</p>
    </div>
    <div class="instructor-grid">
        <div class="instructor-card">
            <div class="instructor-avatar">
                <!-- Image from your assets folder -->
                <img src="assets/instructor1.jpg" alt="Rahul Sharma">
            </div>
            <div class="instructor-info">
                <h4>Rahul Sharma</h4>
                <p>Data Science Expert</p>
                <span>Ex-Google</span>
            </div>
        </div>
        <div class="instructor-card">
            <div class="instructor-avatar">
                <!-- Image from your assets folder -->
                <img src="assets/instructor2.jpg" alt="Priya Singh">
            </div>
            <div class="instructor-info">
                <h4>Priya Singh</h4>
                <p>Full-Stack Developer</p>
                <span>10+ Years</span>
            </div>
        </div>
        <div class="instructor-card">
            <div class="instructor-avatar">
                <!-- Image from your assets folder -->
                <img src="assets/instructor3.jpg" alt="Dr. Arjun Mehta">
            </div>
            <div class="instructor-info">
                <h4>Dr. Arjun Mehta</h4>
                <p>AI & Machine Learning</p>
                <span>PhD, MIT</span>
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
                <li><a href="#">All Courses</a></li>
                <li><a href="#">Instructors</a></li>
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
