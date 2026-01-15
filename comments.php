<?php
require 'db.php';
require 'auth.php';
requireLogin();

$isLogged = isset($_SESSION["user_id"]);

$meme_id = (int)$_GET["meme_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = trim($_POST["content"]);

    $stmt = $pdo->prepare("INSERT INTO comments (meme_id, user_id, content) VALUES (?,?,?)");
    $stmt->execute([$meme_id, $_SESSION["user_id"], $content]);
}

$stmt = $pdo->prepare("
    SELECT c.id, c.user_id, c.content, u.email
    FROM comments c 
    JOIN users u ON c.user_id = u.id
    WHERE c.meme_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$meme_id]);
$comments = $stmt->fetchAll();
?>

<h3>Comments</h3>

<form method="post">
    <textarea name="content" required></textarea><br>
    <button>Add</button>
</form>

<?php foreach ($comments as $c): ?>
    <p><b><?= htmlspecialchars($c["email"]) ?>:</b>
    <?= htmlspecialchars($c["content"]) ?>
    <?php if ($isLogged && ($c["user_id"] == $_SESSION["user_id"] || isAdmin($pdo))): ?>
    <a href="delete_comment.php?id=<?= $c["id"] ?>&meme_id=<?= $meme_id ?>"
       onclick="return confirm('Delete comment?')">delete</a>
<?php endif; ?>
<?php endforeach; ?>
<br>
<a href="memes.php">Return to memes</a>