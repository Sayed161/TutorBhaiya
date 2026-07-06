<?php
// ============================================================
// FILE: login.php (Vulnerable Login with SQL Injection)
// ============================================================
include 'config/database.php';
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
        echo "<script>
        console.log('🔍 PHP Form Data:');
        console.log('Username:', '" . addslashes($username) . "');
        console.log('Password:', '" . addslashes($password) . "');
        console.log('Password Length:', " . strlen($password) . ");
    </script>";

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    // ============================================================
    
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            // Fallback: Check if the password is hashed in the database (bcrypt)
            $hash_query = "SELECT * FROM users WHERE username = ?";
            $stmt = mysqli_prepare($conn, $hash_query);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $username);
                mysqli_stmt_execute($stmt);
                $hash_result = mysqli_stmt_get_result($stmt);
                if ($hash_result && mysqli_num_rows($hash_result) > 0) {
                    $user = mysqli_fetch_assoc($hash_result);
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];
                        header("Location: dashboard.php");
                        exit;
                    }
                }
                mysqli_stmt_close($stmt);
            }
            $error = "Invalid username or password";
        }
    } else {
        $error = "SQL Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TutorBhaiya · Login</title>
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

        /* ===== LOGIN SECTION ===== */
        .login-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 2rem;
        }

        .login-box {
            background: white;
            padding: 3rem 2.5rem;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            width: 100%;
            max-width: 420px;
            border: 1px solid #f0f0f0;
        }

        .login-box .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-box .auth-header h2 {
            font-size: 1.8rem;
            font-weight: 800;
        }

        .login-box .auth-header p {
            color: var(--text-gray);
            margin-top: 0.3rem;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: var(--secondary);
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafbfc;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
            background: white;
        }

        .login-btn {
            width: 100%;
            padding: 0.9rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);
        }

        .login-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(231, 76, 60, 0.3);
        }

        .error-box {
            color: #dc2626;
            background: #fee2e2;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border: 1px solid #fca5a5;
        }

        .vuln-note {
            background: #fef9e7;
            padding: 1rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            border: 1px dashed #d97706;
            text-align: center;
        }

        .vuln-note strong {
            color: #92400e;
            display: block;
            margin-bottom: 0.5rem;
        }

        .vuln-note code {
            background: #fef3c7;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            display: inline-block;
            margin: 0.2rem;
            border: 1px solid #fcd34d;
            font-weight: 600;
            font-size: 0.8rem;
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
            .login-box {
                padding: 2rem 1.5rem;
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
        <a href="login.php" style="color: var(--primary); font-weight: 600;">Login</a>
        <a href="signup.php" class="btn-nav">Get Started</a>
    </div>
</nav>

<!-- ===== LOGIN FORM ===== -->
<div class="login-wrapper">
    <div class="login-box">
        <div class="auth-header">
            <h2>Welcome Back</h2>
            <p>Sign in to continue your learning journey</p>
        </div>

        <?php if ($error): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" id="username" placeholder="Enter username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" id="password" placeholder="Enter password">
            </div>
            
            <button type="submit" class="login-btn"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>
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
