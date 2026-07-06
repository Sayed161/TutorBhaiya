<?php
// ============================================================
// FILE: profile.php (Decorative User Profile Page)
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role     = isset($_SESSION['role']) ? $_SESSION['role'] : 'student';

// Fetch full user record
$query  = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user   = mysqli_fetch_assoc($result);

// ── Handle email update ──────────────────────────────────────
$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_email'])) {
    $new_email = trim($_POST['new_email']);

    if (empty($new_email)) {
        $error_msg = 'Email address cannot be empty.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please enter a valid email address.';
    } else {
        $safe_email = mysqli_real_escape_string($conn, $new_email);
        $update_sql = "UPDATE users SET email = '$safe_email' WHERE username = '$username'";
        if (mysqli_query($conn, $update_sql)) {
            $user['email'] = $new_email;   // refresh displayed value
            $success_msg   = 'Email updated successfully!';
        } else {
            $error_msg = 'Failed to update email. Please try again.';
        }
    }
}

// Avatar initial (first letter of username)
$avatar_letter = strtoupper(substr($username, 0, 1));

// Role badge colour
$role_colors = [
    'admin'   => ['bg' => '#fee2e2', 'text' => '#991b1b', 'icon' => 'fa-shield-alt'],
    'teacher' => ['bg' => '#fef3c7', 'text' => '#92400e', 'icon' => 'fa-chalkboard-teacher'],
    'student' => ['bg' => '#e0f2fe', 'text' => '#0c4a6e', 'icon' => 'fa-user-graduate'],
];
$rc = $role_colors[$role] ?? $role_colors['student'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile – TutorBhaiya</title>
    <meta name="description" content="View and manage your TutorBhaiya profile. Update your email and account details.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== TOKENS ===== */
        :root {
            --primary:       #e74c3c;
            --primary-hover: #c0392b;
            --secondary:     #2c3e50;
            --bg:            #f8fafc;
            --text-dark:     #0f172a;
            --text-gray:     #64748b;
            --card-shadow:   0 10px 30px rgba(0,0,0,.05);
            --card-hover:    0 18px 45px rgba(0,0,0,.09);
            --radius-lg:     20px;
            --radius-sm:     12px;
            --success:       #10b981;
            --danger:        #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        a { text-decoration: none; color: inherit; }

        /* ===== NAVBAR ===== */
        .navbar {
            background: #fff;
            padding: 1rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,.04);
        }
        .navbar .logo {
            display: flex; align-items: center; gap: 8px;
            font-weight: 800; font-size: 1.5rem; color: #000;
        }
        .navbar .logo i {
            color: var(--primary); font-size: 1.6rem;
            background: #ffeceb; padding: 6px; border-radius: 8px;
        }
        .navbar .logo span { color: var(--primary); }
        .nav-links { display: flex; align-items: center; gap: 1.5rem; }
        .nav-links a { color: var(--secondary); font-weight: 500; font-size: .95rem; transition: color .3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); font-weight: 600; }
        .user-badge {
            background: #f1f3f5; padding: .4rem 1rem; border-radius: 50px;
            font-size: .85rem; display: flex; align-items: center; gap: 6px; color: var(--secondary);
        }

        /* ===== PAGE LAYOUT ===== */
        .page-wrapper { flex: 1; padding: 2.5rem 1.5rem; }
        .container { max-width: 860px; margin: 0 auto; }

        /* ===== HERO BANNER ===== */
        .profile-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
            border-radius: var(--radius-lg);
            padding: 2.5rem 2.5rem 5rem;
            position: relative;
            overflow: hidden;
            margin-bottom: 0;
        }
        .profile-hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(231,76,60,.35) 0%, transparent 70%);
            border-radius: 50%;
        }
        .profile-hero::after {
            content: '';
            position: absolute;
            bottom: -40px; left: 30px;
            width: 180px; height: 180px;
            background: radial-gradient(circle, rgba(99,179,237,.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-decoration {
            position: absolute;
            top: 1.2rem; right: 1.8rem;
            display: flex; gap: .6rem; z-index: 2;
        }
        .hero-dot {
            width: 10px; height: 10px; border-radius: 50%;
            background: rgba(255,255,255,.2);
        }
        .hero-top { display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2; }
        .hero-title { color: rgba(255,255,255,.6); font-size: .8rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: .3rem; }
        .hero-name  { color: #fff; font-size: 2rem; font-weight: 800; line-height: 1.2; }
        .hero-name span { color: var(--primary); }

        /* ===== AVATAR FLOAT ===== */
        .avatar-float-wrap {
            position: relative;
            margin-top: -4rem;
            display: flex;
            align-items: flex-end;
            gap: 1.5rem;
            padding: 0 2rem;
            z-index: 10;
        }
        .avatar-ring {
            width: 96px; height: 96px;
            background: linear-gradient(135deg, var(--primary), #ff6b6b);
            border-radius: 50%;
            padding: 4px;
            box-shadow: 0 8px 24px rgba(231,76,60,.4);
            flex-shrink: 0;
        }
        .avatar-inner {
            width: 100%; height: 100%;
            background: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.4rem; font-weight: 800; color: var(--primary);
        }
        .avatar-meta { padding-bottom: .4rem; }
        .avatar-meta .uname { font-size: 1.3rem; font-weight: 700; color: var(--text-dark); }
        .role-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: <?php echo $rc['bg']; ?>;
            color: <?php echo $rc['text']; ?>;
            padding: .25rem .7rem; border-radius: 30px;
            font-size: .75rem; font-weight: 700; margin-top: .3rem;
            text-transform: capitalize;
        }

        /* ===== CARDS GRID ===== */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
            margin-top: 1.8rem;
        }
        .info-card {
            background: #fff;
            border-radius: var(--radius-sm);
            padding: 1.4rem 1.6rem;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
            display: flex; align-items: flex-start; gap: 1rem;
            transition: box-shadow .3s, transform .3s;
        }
        .info-card:hover { box-shadow: var(--card-hover); transform: translateY(-3px); }
        .info-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; flex-shrink: 0;
        }
        .ic-blue  { background: #eff6ff; color: #3b82f6; }
        .ic-red   { background: #fff1f2; color: var(--primary); }
        .ic-green { background: #f0fdf4; color: var(--success); }
        .ic-amber { background: #fffbeb; color: #d97706; }
        .info-body {}
        .info-label { font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .8px; color: var(--text-gray); }
        .info-val   { font-size: 1rem; font-weight: 600; color: var(--text-dark); margin-top: .2rem; word-break: break-all; }
        .info-val.muted { color: var(--text-gray); font-weight: 400; font-style: italic; }

        /* ===== EMAIL UPDATE CARD ===== */
        .email-update-card {
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 2rem 2rem;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
            margin-top: 1.5rem;
        }
        .section-head {
            display: flex; align-items: center; gap: .7rem;
            margin-bottom: 1.5rem;
        }
        .section-head-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: #fff1f2; color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }
        .section-head h3 { font-size: 1.1rem; font-weight: 700; color: var(--secondary); }
        .section-head p  { font-size: .82rem; color: var(--text-gray); margin-top: .1rem; }

        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: .82rem; font-weight: 600; color: var(--text-gray); margin-bottom: .4rem; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .9rem; }
        .form-input {
            width: 100%; padding: .75rem 1rem .75rem 2.6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: .95rem; color: var(--text-dark);
            background: #f8fafc;
            transition: border-color .25s, box-shadow .25s;
            outline: none;
        }
        .form-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(231,76,60,.12); background: #fff; }

        .btn-update {
            display: inline-flex; align-items: center; gap: .5rem;
            background: linear-gradient(135deg, var(--primary), #ff6b6b);
            color: #fff; border: none; padding: .75rem 1.8rem;
            border-radius: 50px; font-weight: 700; font-size: .9rem;
            cursor: pointer; transition: all .3s;
            box-shadow: 0 4px 14px rgba(231,76,60,.35);
        }
        .btn-update:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(231,76,60,.45); }
        .btn-update:active { transform: scale(.97); }

        /* ===== ALERTS ===== */
        .alert {
            display: flex; align-items: center; gap: .7rem;
            padding: .85rem 1.1rem; border-radius: var(--radius-sm);
            font-size: .88rem; font-weight: 500; margin-bottom: 1.2rem;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ===== BACK LINK ===== */
        .back-strip {
            margin-top: 1.5rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .btn-back {
            display: inline-flex; align-items: center; gap: .5rem;
            color: var(--text-gray); font-weight: 500; font-size: .9rem;
            padding: .5rem 1.2rem; border-radius: 50px;
            border: 1.5px solid #e2e8f0; background: #fff;
            transition: all .25s;
        }
        .btn-back:hover { border-color: var(--primary); color: var(--primary); background: #fff1f2; }

        /* ===== FOOTER ===== */
        footer { background: #111827; color: #f9fafb; padding: 4rem 2rem 1rem; margin-top: auto; }
        .footer-container {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 3rem;
        }
        .footer-col h5 { font-size: 1.1rem; font-weight: 700; margin-bottom: 1.2rem; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: .8rem; }
        .footer-col ul li a { color: #9ca3af; transition: color .3s; font-size: .95rem; }
        .footer-col ul li a:hover { color: #fff; }
        .footer-brand { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 1.3rem; color: #fff; margin-bottom: .5rem; }
        .footer-brand i { color: var(--primary); }
        .footer-brand span { color: var(--primary); }
        .footer-col p { color: #9ca3af; font-size: .9rem; line-height: 1.6; }
        .social-links { display: flex; gap: 1rem; margin-top: 1rem; }
        .social-links a {
            width: 36px; height: 36px; background: #1f2937; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: all .3s; color: #f9fafb;
        }
        .social-links a:hover { background: var(--primary); transform: translateY(-3px); }
        .footer-bottom {
            max-width: 1200px; margin: 3rem auto 0;
            border-top: 1px solid #1f2937; padding-top: 1.5rem;
            display: flex; justify-content: space-between; flex-wrap: wrap;
            gap: 1rem; color: #6b7280; font-size: .85rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 640px) {
            .navbar { flex-direction: column; gap: 1rem; padding: 1rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .info-grid { grid-template-columns: 1fr; }
            .avatar-float-wrap { padding: 0 1.2rem; }
            .profile-hero { padding: 2rem 1.5rem 4.5rem; }
            .email-update-card { padding: 1.5rem; }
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
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php" class="active">Profile</a>
        <?php if ($role === 'admin'): ?>
            <a href="admin.php">Admin</a>
        <?php endif; ?>
        <span class="user-badge">
            <i class="fas fa-user-circle"></i>
            <?php echo htmlspecialchars($username); ?>
        </span>
        <a href="logout.php" style="color:#f87171;">Logout</a>
    </div>
</nav>

<!-- ===== PAGE WRAPPER ===== -->
<div class="page-wrapper">
<div class="container">

    <!-- HERO BANNER -->
    <div class="profile-hero">
        <div class="hero-decoration">
            <div class="hero-dot"></div>
            <div class="hero-dot" style="background:rgba(255,255,255,.45)"></div>
            <div class="hero-dot"></div>
        </div>
        <div class="hero-top">
            <div>
                <div class="hero-title">My Account</div>
                <div class="hero-name">Hello, <span><?php echo htmlspecialchars($username); ?></span> 👋</div>
            </div>
            <i class="fas fa-user-circle" style="color:rgba(255,255,255,.08);font-size:6rem;position:relative;z-index:2;"></i>
        </div>
    </div>

    <!-- AVATAR FLOAT -->
    <div class="avatar-float-wrap">
        <div class="avatar-ring">
            <div class="avatar-inner"><?php echo $avatar_letter; ?></div>
        </div>
        <div class="avatar-meta">
            <div class="uname"><?php echo htmlspecialchars($username); ?></div>
            <div class="role-badge">
                <i class="fas <?php echo $rc['icon']; ?>"></i>
                <?php echo htmlspecialchars($role); ?>
            </div>
        </div>
    </div>

    <!-- INFO CARDS -->
    <div class="info-grid">
        <div class="info-card">
            <div class="info-icon ic-blue"><i class="fas fa-user"></i></div>
            <div class="info-body">
                <div class="info-label">Username</div>
                <div class="info-val"><?php echo htmlspecialchars($user['username']); ?></div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon ic-amber"><i class="fas <?php echo $rc['icon']; ?>"></i></div>
            <div class="info-body">
                <div class="info-label">Role</div>
                <div class="info-val" style="text-transform:capitalize;"><?php echo htmlspecialchars($user['role']); ?></div>
            </div>
        </div>

        <div class="info-card" style="grid-column: span 2;">
            <div class="info-icon ic-red"><i class="fas fa-envelope"></i></div>
            <div class="info-body">
                <div class="info-label">Email Address</div>
                <div class="info-val <?php echo empty($user['email']) ? 'muted' : ''; ?>">
                    <?php echo !empty($user['email']) ? htmlspecialchars($user['email']) : 'No email set'; ?>
                </div>
            </div>
        </div>
    </div>


    <!-- BACK LINK -->
    <div class="back-strip">
        <a href="dashboard.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="email_changed.php" class="btn-back" style="color:var(--primary);border-color:var(--primary);background:#fff1f2;">
            <i class="fas fa-envelope"></i> Change Email
        </a>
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
        <span>Made with <i class="fas fa-heart" style="color:var(--primary)"></i> for learners</span>
    </div>
</footer>

</body>
</html>
