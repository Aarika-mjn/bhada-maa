<?php
session_start();
include("db.php");

$pending = $_SESSION['pending_signup'] ?? null;
$error   = '';

if(!$pending){
    header('Location: signup.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email_code = trim($_POST['email_otp'] ?? '');

    if(time() > ($pending['otp_expires'] ?? 0)){
        $error = 'OTP expired. Please resend and try again.';
    } elseif($email_code !== ($pending['email_otp'] ?? '')){
        $error = 'Invalid OTP. Please check and try again.';
    } else {
        $fullname = $pending['fullname'];
        $email    = $pending['email'];
        $phone    = $pending['phone'];
        $password = password_hash($pending['password_raw'], PASSWORD_DEFAULT);
        $role     = $pending['role'];

        $stmt = $conn->prepare('INSERT INTO users (fullname, email, password, role, phone) VALUES (?, ?, ?, ?, ?)');
        if($stmt){
            $stmt->bind_param('sssss', $fullname, $email, $password, $role, $phone);
            if($stmt->execute()){
                $stmt->close();
                unset($_SESSION['pending_signup']);
                $_SESSION['flash'] = 'Registration complete. You can now login.';
                header('Location: login.php');
                exit;
            } else {
                $error = 'Failed to complete registration: ' . $stmt->error;
                $stmt->close();
            }
        } else {
            $error = 'Server error while creating account.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verify your account — BHADA-MAA</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .verify-wrap { max-width: 480px; margin: 60px auto; padding: 18px; }
        .box         { background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); }
        .box h2      { margin-bottom: 16px; color: #1A3A4A; }
        .field       { margin-bottom: 14px; }
        .field label { display: block; margin-bottom: 6px; font-weight: 600; color: #1A3A4A; }
        .field input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; letter-spacing: 6px; text-align: center; }
        .info  { background: #f0f8ff; padding: 12px; border-radius: 6px; border: 1px solid #cce4f7; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fff0f0; color: #8b1f1f; padding: 12px; border-radius: 6px; margin-bottom: 14px; }
        .btn   { background: #1A3A4A; color: #fff; padding: 11px 20px; border-radius: 6px; border: none; cursor: pointer; font-size: 15px; }
        .btn:hover { background: #2E5567; }
    </style>
</head>
<body>

<div class="verify-wrap">
    <div class="box">
        <h2>Verify your account</h2>

        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if(!empty($_SESSION['flash'])): ?>
            <div class="info"><?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
        <?php endif; ?>

        <div class="info">
            We sent a 6-digit code to <strong><?php echo htmlspecialchars($pending['email']); ?></strong>.<br>
            Check your inbox and enter the code below.
        </div>

        <form method="POST">
            <div class="field">
                <label for="email_otp">6-digit verification code</label>
                <input type="text" id="email_otp" name="email_otp"
                       maxlength="6" placeholder="000000"
                       autocomplete="one-time-code"
                       inputmode="numeric"
                       pattern="[0-9]{6}"
                       required>
            </div>

            <div style="display:flex; gap:12px; align-items:center; margin-top:6px;">
                <button class="btn" type="submit">Verify &amp; Create Account</button>
                <a href="resend_otp.php" style="font-size:14px; color:#1A3A4A;">Resend code</a>
            </div>
        </form>

        <p style="margin-top:16px; font-size:13px; color:#888;">
            Wrong email? <a href="signup.php">Go back</a>
        </p>
    </div>
</div>

</body>
</html>