<?php
// ============================================================
// FILE: email_changed.php (Dedicated Email Update Page)
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username    = $_SESSION['username'];
$role        = isset($_SESSION['role']) ? $_SESSION['role'] : 'student';
$success_msg = '';
$error_msg   = '';

// Fetch current user data
$query  = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user   = mysqli_fetch_assoc($result);

// ── Handle email update ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_email'])) {
    $new_email = trim($_POST['new_email']);

    if (empty($new_email)) {
        $error_msg = 'Email address cannot be empty.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please enter a valid email address.';
    } elseif ($new_email === $user['email']) {
        $error_msg = 'This is already your current email address.';
    } else {
        $safe_email = mysqli_real_escape_string($conn, $new_email);
        $update_sql = "UPDATE users SET email = '$safe_email' WHERE username = '$username'";
        if (mysqli_query($conn, $update_sql)) {
            $user['email']     = $new_email;   // refresh displayed value
            $_SESSION['email'] = $new_email;   // sync session for all pages
            $success_msg       = 'Email updated successfully!';
        } else {
            $error_msg = 'Failed to update email. Please try again.';
        }
    }
}

$avatar_letter = strtoupper(substr($username, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Email – TutorBhaiya</title>
    <meta name="description" content="Update your TutorBhaiya account email address.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:       #e74c3c;
            --primary-hover: #c0392b;
            --secondary:     #2c3e50;
            --bg:            #f8fafc;
            --text-dark:     #0f172a;
            --text-gray:     #64748b;
            --card-shadow:   0 10px 30px rgba(0,0,0,.05);
            --radius-lg:     20px;
            --radius-sm:     12px;
            --success:       #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
        .navbar .logo { display: flex; align-items: center; gap: 8px; font-weight: 800; font-size: 1.5rem; color: #000; }
        .navbar .logo i { color: var(--primary); font-size: 1.6rem; background: #ffeceb; padding: 6px; border-radius: 8px; }
        .navbar .logo span { color: var(--primary); }
        .nav-links { display: flex; align-items: center; gap: 1.5rem; }
        .nav-links a { color: var(--secondary); font-weight: 500; font-size: .95rem; transition: color .3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); font-weight: 600; }
        .user-badge {
            background: #f1f3f5; padding: .4rem 1rem; border-radius: 50px;
            font-size: .85rem; display: flex; align-items: center; gap: 6px; color: var(--secondary);
        }

        /* ===== PAGE ===== */
        .page-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
        }

        /* ===== CARD ===== */
        .email-card {
            background: #fff;
            border-radius: var(--radius-lg);
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
            width: 100%;
            max-width: 480px;
            overflow: hidden;
        }

        /* Card hero strip */
        .card-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 2.2rem 2rem 2.5rem;
            position: relative;
            overflow: hidden;
        }
        .card-hero::before {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(231,76,60,.35) 0%, transparent 70%);
            border-radius: 50%;
        }
        .card-hero-inner { position: relative; z-index: 2; display: flex; align-items: center; gap: 1rem; }
        .hero-avatar {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--primary), #ff6b6b);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; font-weight: 800; color: #fff;
            box-shadow: 0 4px 14px rgba(231,76,60,.4);
            flex-shrink: 0;
        }
        .hero-text-sub { color: rgba(255,255,255,.55); font-size: .75rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: .2rem; }
        .hero-text-title { color: #fff; font-size: 1.25rem; font-weight: 700; }

        /* Card body */
        .card-body { padding: 2rem; }

        /* Current email display */
        .current-email-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius-sm);
            padding: 1rem 1.2rem;
            display: flex;
            align-items: center;
            gap: .8rem;
            margin-bottom: 1.8rem;
        }
        .ce-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: #fff1f2; color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; flex-shrink: 0;
        }
        .ce-label { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .8px; color: var(--text-gray); }
        .ce-value { font-size: .95rem; font-weight: 600; color: var(--text-dark); word-break: break-all; }
        .ce-value.muted { color: var(--text-gray); font-style: italic; font-weight: 400; }

        /* Form */
        .form-label { display: block; font-size: .82rem; font-weight: 600; color: var(--text-gray); margin-bottom: .45rem; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .9rem; pointer-events: none; }
        .form-input {
            width: 100%; padding: .8rem 1rem .8rem 2.6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: .95rem; color: var(--text-dark);
            background: #f8fafc;
            transition: border-color .25s, box-shadow .25s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(231,76,60,.12);
            background: #fff;
        }
        .form-group { margin-bottom: 1.4rem; }

        /* Button */
        .btn-update {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            background: linear-gradient(135deg, var(--primary), #ff6b6b);
            color: #fff; border: none; padding: .85rem 1.8rem;
            border-radius: 50px; font-weight: 700; font-size: .95rem;
            cursor: pointer; transition: all .3s;
            box-shadow: 0 4px 14px rgba(231,76,60,.35);
            margin-top: .5rem;
        }
        .btn-update:hover { transform: translateY(-2px); box-shadow: 0 6px 22px rgba(231,76,60,.45); }
        .btn-update:active { transform: scale(.97); }

        /* Alerts */
        .alert {
            display: flex; align-items: flex-start; gap: .7rem;
            padding: .9rem 1.1rem; border-radius: var(--radius-sm);
            font-size: .88rem; font-weight: 500; margin-bottom: 1.4rem;
        }
        .alert i { margin-top: 2px; flex-shrink: 0; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 1rem;
            color: var(--text-gray); font-size: .8rem;
            margin: 1.5rem 0 1.2rem;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }

        /* Back link */
        .btn-back {
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            border: 1.5px solid #e2e8f0; border-radius: 50px;
            padding: .65rem 1.2rem; font-size: .88rem; font-weight: 500;
            color: var(--text-gray); background: #fff;
            transition: all .25s; width: 100%;
        }
        .btn-back:hover { border-color: var(--primary); color: var(--primary); background: #fff1f2; }

        /* ===== FOOTER ===== */
        footer { background: #111827; color: #f9fafb; padding: 3rem 2rem 1rem; margin-top: auto; }
        .footer-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1rem;
        }
        .footer-brand { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 1.2rem; }
        .footer-brand i, .footer-brand span { color: var(--primary); }
        .footer-copy { color: #6b7280; font-size: .85rem; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            .navbar { flex-direction: column; gap: 1rem; padding: 1rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .card-body { padding: 1.5rem; }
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
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="email_changed.php" class="active">Email</a>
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

<!-- ===== MAIN ===== -->
<div class="page-wrapper">
    <div class="email-card">

        <!-- Card Hero -->
        <div class="card-hero">
            <div class="card-hero-inner">
                <div class="hero-avatar"><?php echo $avatar_letter; ?></div>
                <div>
                    <div class="hero-text-sub">Account Settings</div>
                    <div class="hero-text-title">Change Email Address</div>
                </div>
            </div>
        </div>

        <!-- Card Body -->
        <div class="card-body">

            <!-- Current Email -->
            <div class="current-email-box">
                <div class="ce-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <div class="ce-label">Current Email</div>
                    <div class="ce-value <?php echo empty($user['email']) ? 'muted' : ''; ?>">
                        <?php echo !empty($user['email']) ? htmlspecialchars($user['email']) : 'No email set yet'; ?>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <?php if ($success_msg): ?>
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($success_msg); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error_msg): ?>
                <div class="alert alert-error" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
            <?php endif; ?>

            <!-- Update Form -->
            <form id="email-change-form" method="POST" action="email_changed.php">
                <div class="form-group">
                    <label class="form-label" for="new_email">New Email Address</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input
                            type="email"
                            id="new_email"
                            name="new_email"
                            class="form-input"
                            placeholder="e.g. yourname@example.com"
                            required
                            autocomplete="email"
                        >
                    </div>
                </div>

                <button type="submit" class="btn-update" id="update-btn">
                    <i class="fas fa-save"></i> Update Email
                </button>
            </form>

            <div class="divider">or</div>

            <a href="profile.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </a>

        </div>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <i class="fas fa-graduation-cap"></i>
            Tutor<span>Bhaiya</span>
        </div>
        <div class="footer-copy">&copy; 2026 TutorBhaiya. All rights reserved.</div>
    </div>
</footer>

<script>
    // Add loading state on submit
    document.getElementById('email-change-form').addEventListener('submit', function () {
        const btn = document.getElementById('update-btn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        btn.disabled = true;
    });
</script>

</body>
</html>
