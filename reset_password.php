<?php
require 'db.php';

if (!isset($_GET["token"])) {
    die("No token");
}

$token = $_GET["token"];

$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("invalid or outdated token.");
}
?>

<!DOCTYPE html>
<html lang="pl">
<body>
    <h2>Set new password</h2>

    <form method="POST" action="reset_password_process.php">
        <input type="hidden" name="token" value="<?php echo $token; ?>">

        <input type="password" name="password" placeholder="New password" required>
        <input type="password" name="password2" placeholder="Repeat password" required>

        <button type="submit">Change password</button>
    </form>
</body>
</html>
