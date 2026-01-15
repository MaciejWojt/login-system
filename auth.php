<?php
session_start();

function requireLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin($pdo) {
    requireLogin();

    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
    $user = $stmt->fetch();

    if (!$user || $user["role"] !== "admin") {
        http_response_code(403);
        die("Access denied");
    }
}

function isAdmin($pdo) {
    if (!isset($_SESSION["user_id"])) return false;

    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
    $u = $stmt->fetch();

    return $u && $u["role"] === "admin";
}