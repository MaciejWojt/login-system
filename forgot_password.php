<?php
require 'db.php';
require 'mailer.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 7200); // 1 hour

        $stmt = $pdo->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE email=?");
        $stmt->execute([$token, $expires, $email]);

        $resetLink = "http://localhost:8888/login-system/reset_password.php?token=$token";

        sendPasswordResetMail($email, $resetLink);
    }

    echo "If email exists in system — reset link was sent.";
}
?>

<!DOCTYPE html>
<html lang="pl">
<body>
    <h2>Password reset</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Your email" required>
        <button type="submit">Send reset link</button>
    </form>
</body>
</html>
