<?php
require 'db.php';
require 'auth.php';
requireLogin();

$isLogged = isset($_SESSION["user_id"]);

$q = $_GET["q"] ?? "";

$stmt = $pdo->prepare("
    SELECT m.*, u.email 
    FROM memes m 
    JOIN users u ON m.user_id = u.id
    WHERE m.title LIKE ?
    ORDER BY m.created_at DESC
");
$stmt->execute(["%$q%"]);
$memes = $stmt->fetchAll();
?>

<h2>Meme Service</h2>

<form method="get">
    <input name="q" placeholder="Search memes" value="<?= htmlspecialchars($q) ?>">
    <button>Search</button>
</form>

<a href="upload_meme.php">➕ Add meme</a><br><br>

<?php foreach ($memes as $m): ?>
    <div style="border:1px solid #ccc;padding:10px;margin:10px;">
        <h3><?= htmlspecialchars($m["title"]) ?></h3>
        <img src="uploads/<?= htmlspecialchars($m["filename"]) ?>" width="300"><br>
        by <?= htmlspecialchars($m["email"]) ?>

        <br>
        <a href="comments.php?meme_id=<?= $m["id"] ?>">Comments</a>
        <?php if ($isLogged && ($m["user_id"] == $_SESSION["user_id"] || isAdmin($pdo))): ?>
        | <a href="delete_meme.php?id=<?= $m["id"] ?>"
         onclick="return confirm('Delete this meme?')">Delete</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
<a href="logout.php">Logout</a>