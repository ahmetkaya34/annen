<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.html"); exit(); }

$user_id = $_SESSION['user_id'];
$unban_cost = 100.00;

$stmt = $conn->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user && $user['balance'] >= $unban_cost) {
    $stmt = $conn->prepare("UPDATE users SET balance = balance - ?, is_banned = 0, ban_expires_at = NULL WHERE id = ?");
    $stmt->execute([$unban_cost, $user_id]);
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: banned.php");
    exit();
}
?>