<?php
session_start();
include("db.php");

// PHPMailer imports must be at the TOP of the file
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';

$error = '';

if(isset($_POST['register'])){

    $fullname     = trim($_POST['fullname']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';
    $role         = $_POST['role'] ?? 'buyer';

    if($email === '' || $phone === ''){
        $error = 'Email and phone number are required.';
    } elseif($password_raw === '' || $confirm === ''){
        $error = 'Please enter and confirm your password.';
    } elseif($password_raw !== $confirm){
        $error = 'Passwords do not match.';
    } elseif(!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)){
        $error = 'Please enter a valid phone number.';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = 'Please enter a valid email address.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->bind_param('s', $email);
        $check->execute();
        $check->store_result();
        if($check->num_rows > 0){
            $error = 'An account with this email already exists.';
            $check->close();
        } else {
            $check->close();

            $email_otp = rand(100000, 999999);
            $expires   = time() + 15 * 60;

            $_SESSION['pending_signup'] = [
                'fullname'       => $fullname,
                'email'          => $email,
                'phone'          => $phone,
                'password_raw'   => $password_raw,
                'role'           => $role,
                'email_otp'      => (string)$email_otp,
                'otp_expires'    => $expires,
                'debug_show_otp' => false
            ];

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'aarikamzn@gmail.com';
                $mail->Password   = 'vygi yydd pwhe aqcx';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;
                $mail->setFrom('aarika.mzn05@gmail.com', 'BHADA-MAA');
                $mail->addAddress($email);
                $mail->Subject = 'Your BHADA-MAA verification code';
                $mail->Body    = "Hi $fullname,\n\nYour verification code is: $email_otp\n\nIt expires in 15 minutes.";
                $mail->send();
            } catch (Exception $e) {
                error_log('Mailer error: ' . $mail->ErrorInfo);
            }

            header('Location: verify_signup.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div style="display:flex;align-items:center;gap:16px;">
        <a href="index.php" class="logo">
            <img src="uploads/Logo.png" width="140px" alt="Logo">
        </a>
    </div>
    <div class="nav-center">
        <div style="position:relative;">
            <input type="search" id="search" placeholder="Search items, e.g. camera">
            <div id="search-results" class="search-results"></div>
        </div>
    </div>
    <div style="display:flex;align-items:center;">
        <div class="dropdown">
            <button class="dropbtn">Categories ▾</button>
            <div class="dropdown-content">
                <a href="browse_items.php?category=Electronics">Electronics</a>
                <a href="browse_items.php?category=Vehicles">Vehicles</a>
                <a href="browse_items.php?category=Furniture">Furniture</a>
                <a href="browse_items.php?category=Tools">Tools</a>
                <a href="browse_items.php?category=Events">Events</a>
                <a href="browse_items.php?category=Sports">Sports</a>
            </div>
        </div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
                <a href="buyer/dashboard.php" class="btn">Dashboard</a>
            <?php elseif(isset($_SESSION['role']) && $_SESSION['role'] === 'seller'): ?>
                <a href="seller/dashboard.php" class="btn">Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="signup.php" class="btn">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<div class="form-container">
    <h2>Create Account</h2>

    <?php if(!empty($error)): ?>
        <p style="color:red;background:#fff0f0;padding:10px;border-radius:6px;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="text"     name="fullname"        placeholder="Full Name"                     required>
        <input type="email"    name="email"            placeholder="Email"                         required>
        <input type="tel"      name="phone"            placeholder="Phone number e.g. 9812345678"
               pattern="[0-9+\-\s()]{7,20}"                                                       required>
        <input type="password" name="password"         placeholder="Password"                      required>
        <input type="password" name="confirm_password" placeholder="Confirm Password"              required>
        <select name="role">
            <option value="buyer">Buyer</option>
            <option value="seller">Seller</option>
        </select>
        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

<script src="script.js"></script>
</body>
</html>