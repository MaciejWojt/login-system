<?php
require 'auth.php';
requireLogin();

echo "Welcome! You are logged in.<br>";
echo "<a href='memes.php'>Go to Meme Service</a><br>";
echo "<a href='logout.php'>Logout</a>";
?>