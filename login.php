<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "Wrong email or password!";
        exit;
    }

    if (!$user["is_active"]) {
        echo "Account not activated. Check your email.";
        exit;
    }

    if (password_verify($password, $user["password"])) {
        session_regenerate_id();
        $_SESSION["user_id"] = $user["id"];
        echo "Logged in! <a href='index.php'>Next</a>";
    } else {
        echo "Wrong email or password!";
    }
}
?>
<head>
<link rel="stylesheet" href="style.css">
</head>
<form class="form" method="post">
    <div class="form-group">
    Email: <input type="email" name="email" required><br>
    </div>
    <div class="form-group">
    Password: <input type="password" minlength=8 name="password" required><br>
    </div>
    <button type="submit">Login</button>
    <a href="register.php">Register here!</a><br>
    <a href="forgot_password.php">Forgot password? Reset here!</a>
</form>
