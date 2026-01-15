<?php
require 'db.php';
require 'auth.php';
requireLogin();

$comment_id = (int)($_GET["id"] ?? 0);
$meme_id    = (int)($_GET["meme_id"] ?? 0);

if (!$comment_id || !$meme_id) {
    die("Invalid request");
}

$stmt = $pdo->prepare("
    SELECT user_id FROM comments WHERE id = ?
");
$stmt->execute([$comment_id]);
$comment = $stmt->fetch();

if (!$comment) {
    die("Comment not found");
}

if ($comment["user_id"] != $_SESSION["user_id"] && !isAdmin($pdo)) {
    http_response_code(403);
    die("Access denied");
}

$stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
$stmt->execute([$comment_id]);

header("Location: comments.php?meme_id=" . $meme_id);
exit;