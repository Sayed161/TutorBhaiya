<?php
// ============================================================
// FILE: courses.php (Beautiful Course Listing with SQLi)
// ============================================================
include 'config/database.php';
session_start();

// Get all courses for initial display
$all_courses_query = "SELECT * FROM courses ORDER BY id";
$all_courses_result = mysqli_query($conn, $all_courses_query);
$all_courses = [];
if ($all_courses_result) {
    while ($row = mysqli_fetch_assoc($all_courses_result)) {
        $all_courses[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - TutorBhaiya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e74c3c;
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

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1980px;
            margin: 0 auto;
            padding: 2rem 2rem;
            flex: 1;
        }

        .page-header {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 2.5rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header h1 i {
            color: var(--primary);
        }

        .page-header p {
            color: var(--text-gray);
            font-size: 1.05rem;
        }

        /* ===== SEARCH SECTION ===== */
        .search-wrapper {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #f0f0f0;
            margin-bottom: 2.5rem;
        }

        .search-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .search-header h3 {
            font-size: 1.3rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-header h3 i {
            color: var(--primary);
        }

        .vuln-badge {
            background: #fef3c7;
            color: #92400e;
            padding: 0.3rem 1.2rem;
            border-radius: 50px;
            font-size: 0.8rem;
            border: 1px dashed #d97706;
            font-weight: 600;
        }

        .search-box {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .search-box input {
            flex: 1;
            min-width: 400px;
            padding: 0.8rem 1.2rem;
            border: 2px solid #e5e7eb;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
            background: #fafbfc;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.1);
            background: white;
        }

        .search-box button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);
        }

        .search-box button:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(231, 76, 60, 0.3);
        }

        .search-box .clear-btn {
            background: #f1f3f5;
            color: var(--secondary);
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s ease;
        }

        .search-box .clear-btn:hover {
            background: #e5e7eb;
        }

        /* ===== COURSE CARDS GRID ===== */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        @media (min-width: 1200px) {
            .course-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .course-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #f0f0f0;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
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
        
        .course-card-content {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .course-card .course-id {
            display: inline-block;
            background: #f1f3f5;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.75rem;
            color: var(--text-gray);
            margin-bottom: 0;
        }

        .course-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.15rem;
        }

        .course-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--secondary);
            margin: 0.6rem 0 0.4rem 0;
            line-height: 1.4;
            min-height: 2.8rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .course-card .category {
            color: var(--text-gray);
            font-size: 0.85rem;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .course-card .category i {
            color: var(--primary);
            font-size: 0.8rem;
        }

        .course-card .instructor {
            color: #9ca3af;
            font-size: 0.8rem;
            margin-top: auto;
            padding-top: 0.8rem;
            border-top: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 0.8rem;
        }
        
        .btn-card-details {
            display: block;
            text-align: center;
            background: transparent;
            border: 2px solid #e5e7eb;
            color: var(--secondary);
            padding: 0.6rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }
        
        .btn-card-details:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* ===== SEARCH RESULTS ===== */
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .results-count {
            font-size: 0.95rem;
            color: var(--text-gray);
        }

        .results-count strong {
            color: var(--secondary);
        }

        .no-results {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-gray);
            grid-column: 1 / -1;
        }

        .no-results i {
            font-size: 3rem;
            color: #d1d5db;
            display: block;
            margin-bottom: 1rem;
        }

        .no-results h3 {
            font-size: 1.3rem;
            color: var(--secondary);
            margin-bottom: 0.3rem;
        }

        /* ===== SQLI HIGHLIGHTS ===== */
        .query-box {
            background: #f1f5f9;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            margin-top: 1rem;
            color: #b45309;
            border: 1px solid #e5e7eb;
            overflow-x: auto;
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
            margin-bottom: 0.5rem;
        }

        .payload-section code {
            background: #fef3c7;
            padding: 0.3rem 0.8rem;
            border-radius: 6px;
            display: inline-block;
            margin: 0.2rem;
            font-size: 0.85rem;
            border: 1px solid #fcd34d;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 600;
        }

        .payload-section code:hover {
            background: #fbbf24;
            transform: scale(1.02);
        }

        .sql-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 12px;
            padding: 0.8rem 1.2rem;
            margin-top: 1rem;
            font-family: monospace;
            font-size: 0.85rem;
            color: #991b1b;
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
            .page-header h1 {
                font-size: 2rem;
            }
            .search-wrapper {
                padding: 1.5rem;
            }
            .search-box input {
                min-width: 100%;
            }
            .search-box button {
                width: 100%;
                justify-content: center;
            }
            .search-box .clear-btn {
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
        <a href="index.php">Home</a>
        <a href="courses.php" class="active">Courses</a>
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

<!-- ===== MAIN CONTENT ===== -->
<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-book-open"></i> Our Courses</h1>
        <p>Explore our wide range of expertly crafted courses designed for your success.</p>
    </div>

    <div class="search-wrapper">
        <div class="search-header">
            <h3><i class="fas fa-search"></i> Search Courses</h3>
           
        </div>
        
        <form method="GET" class="search-box">
            <input type="text" name="course_search" placeholder="Search by title or category..." 
                   value="<?php echo isset($_GET['course_search']) ? htmlspecialchars($_GET['course_search']) : ''; ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            <?php if (isset($_GET['course_search']) && !empty($_GET['course_search'])): ?>
                <a href="courses.php" class="clear-btn">
                    <i class="fas fa-times"></i> Clear
                </a>
            <?php endif; ?>
        </form>

        <?php
        // ============================================================
        // Check if search parameter exists
        if (isset($_GET['course_search']) && !empty($_GET['course_search'])) {
            $search = $_GET['course_search'];
     
            $query = "SELECT * FROM courses WHERE title LIKE '%$search%' OR category LIKE '%$search%'";
            echo '<h2>Search results for: ' . $search . '</h2>';
            $result = mysqli_query($conn, $query);
         
            if ($result) {
                
                $num_rows = mysqli_num_rows($result);
                ?>
                
                <div class="results-header">
                    <span class="results-count">
                        <i class="fas fa-list"></i> Found <strong><?php echo $num_rows; ?></strong> result<?php echo ($num_rows != 1 ? 's' : ''); ?>
                    </span>
                </div>
                
                <?php if ($num_rows > 0): ?>
                    <div class="course-grid">
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="course-card">
                                <img src="assets/course<?php echo (($row['id'] - 1) % 6) + 1; ?>.jpg" alt="<?php echo htmlspecialchars($row['title']); ?>" class="course-card-img">
                                <div class="course-card-content">
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.8rem;">
                                       
                                        <span class="course-price">$<?php echo number_format($row['price'], 2); ?></span>
                                    </div>
                                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                    <div class="category"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['category']); ?></div>
                                    <div class="instructor"><i class="fas fa-user-tie"></i> Instructor ID: <?php echo $row['instructor_id']; ?></div>
                                    <a href="course_details.php?id=<?php echo $row['id']; ?>" class="btn-card-details">View Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h3>No Courses Found</h3>
                        <p>We couldn't find any courses matching "<strong><?php echo htmlspecialchars($search); ?></strong>".</p>
                        <p style="margin-top:0.5rem;font-size:0.85rem;color:#9ca3af;">Try a different search term or browse all courses below.</p>
                    </div>
                <?php endif; ?>
                
                <?php
            } else {
                // echo '<div class="sql-error">';
                // echo '<i class="fas fa-bug"></i> <strong>SQL Error:</strong> ' . mysqli_error($conn);
                // echo '</div>';
            }
        }
        ?>

        <!-- ===== PAYLOAD SECTION ===== -->
    
    </div>

    <!-- ===== ALL COURSES ===== -->
    <div style="margin-top: 1rem;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; margin-bottom:1.5rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 1rem;">
            <h3 style="font-size:1.4rem; font-weight:700; display:flex; align-items:center; gap:8px;">
                <i class="fas fa-layer-group" style="color:var(--primary);"></i> All Available Courses
            </h3>
            <span style="font-size:0.9rem; color:var(--text-gray);">
                <i class="fas fa-database"></i> <?php echo count($all_courses); ?> courses
            </span>
        </div>
        
        <?php if (count($all_courses) > 0): ?>
            <div class="course-grid">
                <?php foreach ($all_courses as $course): ?>
                    <div class="course-card">
                        <img src="assets/course<?php echo (($course['id'] - 1) % 6) + 1; ?>.jpg" alt="<?php echo htmlspecialchars($course['title']); ?>" class="course-card-img">
                        <div class="course-card-content">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.8rem;">
                                <span class="course-id">ID: <?php echo $course['id']; ?></span>
                                <span class="course-price">$<?php echo number_format($course['price'], 2); ?></span>
                            </div>
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <div class="category"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($course['category']); ?></div>
                            <div class="instructor"><i class="fas fa-user-tie"></i> Instructor ID: <?php echo $course['instructor_id']; ?></div>
                            <a href="course_details.php?id=<?php echo $course['id']; ?>" class="btn-card-details">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-database"></i>
                <h3>No Courses Available</h3>
                <p>No courses found in the database.</p>
            </div>
        <?php endif; ?>
    </div>

    <a href="index.php" style="display:inline-block; margin-top:2rem; color:var(--primary); font-weight:500; transition:0.3s; display:flex; align-items:center; gap:6px;">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>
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

<script>
// Click on payload to auto-fill and submit
document.querySelectorAll('.payload-section code').forEach(code => {
    code.style.cursor = 'pointer';
});
</script>

</body>
</html>
