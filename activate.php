<?php
require 'db.php';

if (!empty($_GET['code'])) {
    $code = $_GET['code'];

    $stmt = $pdo->prepare("UPDATE users SET is_active = 1 WHERE activation_code = ?");
    $stmt->execute([$code]);

    if ($stmt->rowCount()) {
        echo "Account activated! You can login.";
        echo "<a href='login.php'>Login</a>";
    } else {
        echo "incorrect activation code!";
    }
}
?>
