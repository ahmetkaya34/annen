<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

try {
    $stmt = $conn->prepare("SELECT is_banned, ban_expires_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_status = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user_status) {
        $is_banned = $user_status['is_banned'];
        $ban_expires = is_null($user_status['ban_expires_at']) ? null : new DateTime($user_status['ban_expires_at']);
        $now = new DateTime();

        if ($is_banned == 1 && (is_null($ban_expires) || $ban_expires > $now)) {
            if (basename($_SERVER['PHP_SELF']) != 'banned.php') {
                header("Location: banned.php");
                exit();
            }
        }
    } else {
        session_destroy();
        header("Location: index.html");
        exit();
    }
} catch (PDOException $e) {
    die("Güvenlik kontrolü sırasında veritabanı hatası: " . $e->getMessage());
}
?>