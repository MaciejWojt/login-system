<?php
require 'db.php';
require 'mailer.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $code = bin2hex(random_bytes(32));

    $stmt = $pdo->prepare("INSERT INTO users (email, password, activation_code) VALUES (?, ?, ?)");
    $stmt->execute([$email, $password, $code]);

    sendActivationMail($email, $code);

    echo "Registration finished. Check your email to activate your account.";
}
?>
<head>
<link rel="stylesheet" href="style.css">
</head>
<form class="form" method="post">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" minlength=8 name="password" required><br>
    <button type="submit">Register</button>
</form>
