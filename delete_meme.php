<?php
require 'db.php';
require 'auth.php';
requireLogin();

$id = (int)$_GET["id"];
$admin = isAdmin($pdo);

if ($admin) {
    $stmt = $pdo->prepare("DELETE FROM memes WHERE id=?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("DELETE FROM memes WHERE id=? AND user_id=?");
    $stmt->execute([$id, $_SESSION["user_id"]]);
}

header("Location: memes.php");