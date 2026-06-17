<?php
// ============================================================
// FILE: login.php (Vulnerable Login with SQL Injection)
// ============================================================
// This demonstrates SQL injection in authentication
// ============================================================
include 'config/database.php';
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // ============================================================
    // VULNERABILITY: SQL Injection in Login
    // Direct concatenation of user input
    // ============================================================
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    // ============================================================
    
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit;
        } else {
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
    <title>TutorBhaiya · Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-box {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px;
            border: 1px solid #e2e8f0;
        }
        .login-box h1 { text-align: center; margin-bottom: 1.5rem; }
        .login-box h1 i { color: #fbbf24; }
        .login-box label { font-weight: 600; display: block; margin: 0.8rem 0 0.3rem; }
        .login-box input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #d1d9e6;
            border-radius: 12px;
            font-size: 1rem;
        }
        .login-box button {
            width: 100%;
            padding: 0.8rem;
            background: #0a1e33;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 1.2rem;
            cursor: pointer;
        }
        .login-box button:hover { background: #1a3a5e; }
        .error { color: #dc2626; background: #fee2e2; padding: 0.8rem; border-radius: 12px; margin-top: 1rem; }
        .vuln-note {
            background: #fef9e7;
            padding: 0.8rem;
            border-radius: 12px;
            margin-top: 1rem;
            font-size: 0.85rem;
            border: 1px dashed #d97706;
            text-align: center;
        }
        .query-display {
            background: #f1f5f9;
            padding: 0.8rem;
            border-radius: 12px;
            margin-top: 1rem;
            font-family: monospace;
            font-size: 0.85rem;
            color: #b45309;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h1><i class="fas fa-graduation-cap"></i> TutorBhaiya</h1>
    <h3 style="text-align:center; color:#64748b; font-weight:400;">Login (SQLi Lab)</h3>
    
    <form method="POST" action="">
        <label for="username"><i class="fas fa-user"></i> Username</label>
        <input type="text" name="username" id="username" placeholder="Enter username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
        
        <label for="password"><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" id="password" placeholder="Enter password">
        
        <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php
        // Show the vulnerable query for learning
        $display_query = "SELECT * FROM users WHERE username = '" . $_POST['username'] . "' AND password = '" . $_POST['password'] . "'";
        ?>
        <div class="query-display">
            <i class="fas fa-database"></i> Query: <?php echo htmlspecialchars($display_query); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">❌ <?php echo $error; ?></div>
    <?php endif; ?>

    <div class="vuln-note">
        <i class="fas fa-exclamation-triangle" style="color:#d97706;"></i> 
        <strong>SQLi Payloads:</strong><br>
        <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">admin' #</code>
        <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">' OR '1'='1</code>
        <code style="background:#fef3c7;padding:0.2rem 0.6rem;border-radius:6px;display:inline-block;margin:0.2rem;">admin' OR 1=1 #</code>
        <br><small style="color:#92400e;">⚠️ Use <code>#</code> instead of <code>-- </code> — browsers strip trailing spaces from inputs, breaking the <code>--</code> comment in MariaDB.</small>
    </div>
</div>

</body>
</html>
