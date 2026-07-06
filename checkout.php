<?php
// ============================================================
// FILE: checkout.php (Simulated Payment Checkout)
// ============================================================
include 'config/database.php';
session_start();

if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    $redirect_url = "login.php";
    if (isset($_GET['course_id'])) {
        $redirect_url .= "?redirect=course_details.php?id=" . intval($_GET['course_id']);
    }
    header("Location: $redirect_url");
    exit;
}

if (!isset($_GET['course_id']) || empty($_GET['course_id'])) {
    header("Location: courses.php");
    exit;
}

$course_id = intval($_GET['course_id']);

// Fetch course details
$query = "SELECT c.*, f.name AS instructor_name 
          FROM courses c 
          LEFT JOIN faculty f ON c.instructor_id = f.id 
          WHERE c.id = $course_id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: courses.php");
    exit;
}

$course = mysqli_fetch_assoc($result);

// Fetch user ID
$username = $_SESSION['username'];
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

if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Check if already enrolled
$enroll_check = "SELECT id FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
$enroll_check_res = mysqli_query($conn, $enroll_check);
if ($enroll_check_res && mysqli_num_rows($enroll_check_res) > 0) {
    header("Location: course_details.php?id=$course_id");
    exit;
}

$checkout_success = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $price_paid = $course['price'];
    
    // Attempt enrollment insert
    $insert_query = "INSERT INTO enrollments (user_id, course_id, price_paid) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "iid", $user_id, $course_id, $price_paid);
    
    if (mysqli_stmt_execute($stmt)) {
        $checkout_success = true;
    } else {
        $error = "Payment simulation failed. Details: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TutorBhaiya</title>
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

        /* ===== NAVBAR ===== */
        .navbar {
            background: #ffffff;
            padding: 1rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 1000px;
            width: 100%;
            margin: 3rem auto;
            padding: 0 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* SUCCESS STATE */
        .success-box {
            background: white;
            padding: 3.5rem 2rem;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            text-align: center;
            max-width: 550px;
            margin: 0 auto;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #d1fae5;
            color: var(--success);
            font-size: 2.8rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            animation: scaleUp 0.5s ease-out;
        }

        .success-box h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        .success-box p {
            color: var(--text-gray);
            margin-bottom: 2rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .success-summary {
            background: #f8fafc;
            padding: 1.2rem;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            margin-bottom: 2rem;
            text-align: left;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
        }

        .summary-row:last-child {
            margin-bottom: 0;
            border-top: 1px dashed #e2e8f0;
            padding-top: 0.6rem;
            font-weight: 700;
        }

        .btn-success-cta {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.25);
        }

        .btn-success-cta:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.35);
        }

        /* CHECKOUT WORKFLOW LAYOUT */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 2.5rem;
        }

        .checkout-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            padding: 2.5rem;
        }

        .checkout-header {
            margin-bottom: 2rem;
        }

        .checkout-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkout-header h2 i {
            color: var(--primary);
        }

        .checkout-tabs {
            display: flex;
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 1.8rem;
            gap: 1.5rem;
        }

        .tab-btn {
            background: none;
            border: none;
            padding-bottom: 0.8rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-gray);
            cursor: pointer;
            position: relative;
            transition: color 0.3s;
        }

        .tab-btn.active {
            color: var(--primary);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
            margin-bottom: 1.2rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
            color: var(--secondary);
        }

        .form-group input {
            padding: 0.8rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.95rem;
            outline: none;
            background: #faf1f108;
            transition: all 0.3s;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.8rem;
            color: #10b981;
            background: #ecfdf5;
            padding: 0.5rem;
            border-radius: 8px;
            border: 1px solid #a7f3d0;
            margin-top: 1rem;
        }

        .btn-pay {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.25);
            margin-top: 1.5rem;
        }

        .btn-pay:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.35);
        }

        /* ORDER SUMMARY SIDEBAR */
        .summary-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .summary-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            padding: 2rem;
        }

        .summary-card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 1.2rem;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.8rem;
        }

        .course-preview {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .preview-img {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }

        .preview-details h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--secondary);
            line-height: 1.3;
        }

        .preview-details p {
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-top: 2px;
        }

        .billing-details {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 1.2rem;
            margin-bottom: 1.2rem;
        }

        .billing-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: #475569;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--text-dark);
        }

        .promo-box {
            display: flex;
            gap: 8px;
            margin-top: 1rem;
        }

        .promo-box input {
            flex: 1;
            padding: 0.6rem 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        .promo-box button {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            font-weight: 600;
        }

        /* KEYFRAMES */
        @keyframes scaleUp {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .checkout-grid {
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
</nav>

<!-- ===== MAIN CONTAINER ===== -->
<div class="container">

    <?php if ($checkout_success): ?>
        <!-- Success State -->
        <div class="success-box">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Purchase Successful!</h2>
            <p>Congratulations! You have successfully enrolled in <strong><?php echo htmlspecialchars($course['title']); ?></strong>. Get ready to start learning.</p>
            
            <div class="success-summary">
                <div class="summary-row">
                    <span>Course:</span>
                    <strong><?php echo htmlspecialchars($course['title']); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Payment Method:</span>
                    <span>Simulated Card Payment</span>
                </div>
                <div class="summary-row">
                    <span>Status:</span>
                    <span style="color:var(--success);font-weight:600;"><i class="fas fa-shield-alt"></i> Verified</span>
                </div>
                <div class="summary-row">
                    <span>Total Price:</span>
                    <strong>$<?php echo number_format($course['price'], 2); ?></strong>
                </div>
            </div>
            
            <a href="dashboard.php" class="btn-success-cta">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        </div>

    <?php else: ?>

        <!-- Checkout Workflow -->
        <div class="checkout-grid">
            <!-- Left: Card input -->
            <div class="checkout-card">
                <div class="checkout-header">
                    <h2><i class="fas fa-credit-card"></i> Payment Details</h2>
                </div>

                <?php if ($error): ?>
                    <div style="background:#fee2e2; border:1px solid #fca5a5; color:#b91c1c; padding:0.8rem; border-radius:10px; font-size:0.9rem; margin-bottom:1.5rem;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div class="checkout-tabs">
                    <button class="tab-btn active"><i class="fas fa-credit-card"></i> Credit Card</button>
                    <button class="tab-btn" onclick="alert('Simulation: PayPal selected. Continuing with simulated card for ease of setup.')"><i class="fab fa-paypal"></i> PayPal</button>
                    <button class="tab-btn" onclick="alert('Simulation: Mobile Wallet selected. Continuing with simulated card for ease of setup.')"><i class="fas fa-mobile-alt"></i> Wallet</button>
                </div>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="card_name">Cardholder Name</label>
                        <input type="text" id="card_name" placeholder="John Doe" required value="<?php echo htmlspecialchars($_SESSION['username']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="card_num">Card Number</label>
                        <input type="text" id="card_num" placeholder="4111 2222 3333 4444" required minlength="16" maxlength="19">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry">Expiry Date</label>
                            <input type="text" id="expiry" placeholder="MM/YY" required maxlength="5">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="password" id="cvv" placeholder="•••" required minlength="3" maxlength="4">
                        </div>
                    </div>

                    <div class="secure-badge">
                        <i class="fas fa-lock"></i>
                        <span>Secure 256-bit SSL Encrypted Connection</span>
                    </div>

                    <button type="submit" class="btn-pay">
                        <i class="fas fa-shield-alt"></i> Simulate Payment & Enroll
                    </button>
                </form>
            </div>

            <!-- Right: Order details -->
            <div class="summary-sidebar">
                <div class="summary-card">
                    <h3>Order Summary</h3>
                    
                    <div class="course-preview">
                        <img src="assets/course<?php echo (($course['id'] - 1) % 6) + 1; ?>.jpg" alt="Course Thumbnail" class="preview-img">
                        <div class="preview-details">
                            <h4><?php echo htmlspecialchars($course['title']); ?></h4>
                            <p>Instructor: <?php echo htmlspecialchars($course['instructor_name'] ? $course['instructor_name'] : 'TutorBhaiya Instructor'); ?></p>
                        </div>
                    </div>

                    <div class="billing-details">
                        <div class="billing-row">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($course['price'], 2); ?></span>
                        </div>
                        <div class="billing-row">
                            <span>Discount:</span>
                            <span style="color:var(--success);">- $0.00</span>
                        </div>
                    </div>

                    <div class="total-row">
                        <span>Total:</span>
                        <span>$<?php echo number_format($course['price'], 2); ?></span>
                    </div>

                    <div class="promo-box">
                        <input type="text" placeholder="Promo code">
                        <button type="button" onclick="alert('Promo code applied! (Educational discount 0%)')">Apply</button>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
