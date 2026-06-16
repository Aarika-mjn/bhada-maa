<?php
session_start();
include('db.php');

require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$pending = &$_SESSION['pending_signup'];
if(!$pending){
    header('Location: signup.php');
    exit;
}

// Regenerate OTP
$email_otp = rand(100000, 999999);
$expires   = time() + 15 * 60;

$pending['email_otp']      = (string)$email_otp;
$pending['otp_expires']    = $expires;
$pending['debug_show_otp'] = true;

// Send email
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'aarikamzn@gmail.com';
                $mail->Password   = 'vygi yydd pwhe aqcx';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('aarikamzn@gmail.com', 'BHADA-MAA');
    $mail->addAddress($pending['email']);
    $mail->Subject = 'Your BHADA-MAA verification code';
    $mail->Body    = "Your new BHADA-MAA verification code is: $email_otp\n\nIt expires in 15 minutes.";
    $mail->send();
} catch (Exception $e) {
    error_log('Mailer error: ' . $mail->ErrorInfo);
}

$_SESSION['flash'] = 'Verification code resent.';
header('Location: verify_signup.php');
exit;
?>