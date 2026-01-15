<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["token"];
    $password = $_POST["password"];
    $password2 = $_POST["password2"];

    if ($password !== $password2) {
        die("Password do not match");
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Token invalid or outdated.");
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        UPDATE users 
        SET password=?, reset_token=NULL, reset_expires=NULL 
        WHERE id=?
    ");
    $stmt->execute([$passwordHash, $user["id"]]);

    echo "Password changed. You can now <a href='login.php'>login</a>.";
}
?>
