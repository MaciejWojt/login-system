<?php
require 'db.php';
require 'auth.php';
requireLogin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $file = $_FILES["image"];

    if ($file["size"] > 2*1024*1024) {
        die("File too large");
    }

    $allowed = ["image/jpeg","image/png","image/webp"];
    if (!in_array(mime_content_type($file["tmp_name"]), $allowed)) {
        die("Invalid file type");
    }

    $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
    $name = bin2hex(random_bytes(16)) . "." . $ext;

    move_uploaded_file($file["tmp_name"], "uploads/$name");

    $stmt = $pdo->prepare("INSERT INTO memes (title, filename, user_id) VALUES (?,?,?)");
    $stmt->execute([$title, $name, $_SESSION["user_id"]]);

    header("Location: memes.php");
}
?>

<form method="post" enctype="multipart/form-data">
    <input name="title" placeholder="Meme title" required><br>
    <input type="file" name="image" required><br>
    <button>Upload</button>
</form>