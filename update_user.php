<?php
require 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] < 3) {
    echo json_encode(['status' => 'error', 'message' => 'Yetkiniz yok.']);
    exit();
}

$action = $_POST['action'] ?? '';
$user_id = $_POST['user_id'] ?? 0;

if (empty($action) || empty($user_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Geçersiz istek.']);
    exit();
}

try {
    if ($action === 'update_role') {
        $role_id = $_POST['role_id'];
        $stmt = $conn->prepare("UPDATE users SET role_id = ? WHERE id = ?");
        $stmt->execute([$role_id, $user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Rol başarıyla güncellendi.']);

    } elseif ($action === 'terminate_sub') {
        $stmt = $conn->prepare("UPDATE users SET subscription_expires_at = NOW() WHERE id = ?");
        $stmt->execute([$user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Abonelik başarıyla sonlandırıldı.']);

    } elseif ($action === 'delete_user') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Kullanıcı başarıyla silindi. Yönlendiriliyorsunuz...']);
    
    } elseif ($action === 'add_balance') {
        $amount = $_POST['amount'];
        if (!is_numeric($amount) || $amount <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Geçerli bir tutar girin.']);
            exit();
        }
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$amount, $user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Bakiye başarıyla eklendi.']);

    } elseif ($action === 'temp_ban') {
        $days = $_POST['days'];
        if (!is_numeric($days) || $days <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Geçerli bir gün sayısı girin.']);
            exit();
        }
        $stmt = $conn->prepare("UPDATE users SET is_banned = 1, ban_expires_at = DATE_ADD(NOW(), INTERVAL ? DAY) WHERE id = ?");
        $stmt->execute([$days, $user_id]);
        echo json_encode(['status' => 'success', 'message' => "$days gün süreyle yasaklandı."]);

    } elseif ($action === 'perm_ban') {
        $stmt = $conn->prepare("UPDATE users SET is_banned = 1, ban_expires_at = NULL WHERE id = ?");
        $stmt->execute([$user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Kalıcı olarak yasaklandı.']);

    } elseif ($action === 'unban') {
        $stmt = $conn->prepare("UPDATE users SET is_banned = 0, ban_expires_at = NULL WHERE id = ?");
        $stmt->execute([$user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Yasak kaldırıldı.']);

    } else {
        echo json_encode(['status' => 'error', 'message' => 'Bilinmeyen işlem.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>