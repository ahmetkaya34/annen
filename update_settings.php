<?php
require 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Giriş yapmalısınız.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

try {
    if ($action === 'update_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            echo json_encode(['status' => 'error', 'message' => 'Yeni şifreler uyuşmuyor.']); exit();
        }
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($current_password, $user['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'Mevcut şifre yanlış.']); exit();
        }
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed_password, $user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Şifre başarıyla güncellendi.']);

    } elseif ($action === 'update_status') {
        $status_message = $_POST['status_message'];
        $stmt = $conn->prepare("UPDATE users SET status_message = ? WHERE id = ?");
        $stmt->execute([$status_message, $user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Durum başarıyla güncellendi.']);

    } elseif ($action === 'update_privacy') {
        $allow_friends = $_POST['allow_friend_requests'];
        $message_privacy = $_POST['message_privacy'];
        $stmt = $conn->prepare("UPDATE users SET allow_friend_requests = ?, message_privacy = ? WHERE id = ?");
        $stmt->execute([$allow_friends, $message_privacy, $user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Gizlilik ayarları kaydedildi.']);
        
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Geçersiz işlem.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>