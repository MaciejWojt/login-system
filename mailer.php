<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendActivationMail($email, $code) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'appsec1010@gmail.com';
        $mail->Password   = getenv('SMTP_PASS');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('appsec1010@gmail.com', 'Registration');
        $mail->addAddress($email);

        $mail->Subject = 'Account activation';
        $mail->Body = 'Click in the link to activate your account: 
        http://localhost:8888/login-system/activate.php?code=' . $code;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function sendPasswordResetMail($email, $resetLink) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'appsec1010@gmail.com';
        $mail->Password   = getenv('SMTP_PASS');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('appsec1010@gmail.com', 'Registration');
        $mail->addAddress($email);

        $mail->Subject = 'Password reset';
        $mail->Body = "Click in the link below to reset password: 
        <a href='$resetLink'>$resetLink</a><br><br>
        Link is valid for 1 hour.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }

}

?>
