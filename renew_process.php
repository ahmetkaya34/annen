<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Giriş yapmalısınız.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['activation_code'])) {
    echo json_encode(['status' => 'error', 'message' => 'Aktivasyon kodu girmelisiniz.']);
    exit();
}

$activation_code = $data['activation_code'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, is_used FROM activation_codes WHERE code = :code");
$stmt->execute(['code' => $activation_code]);
$code_data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$code_data) {
    echo json_encode(['status' => 'error', 'message' => 'Aktivasyon kodu geçersiz.']);
    exit();
}

if ($code_data['is_used']) {
    echo json_encode(['status' => 'error', 'message' => 'Bu aktivasyon kodu zaten kullanılmış.']);
    exit();
}

// Aboneliği 30 gün uzat
$stmt = $conn->prepare("UPDATE users SET subscription_expires_at = DATE_ADD(NOW(), INTERVAL 30 DAY) WHERE id = :user_id");
$stmt->execute(['user_id' => $user_id]);

// Aktivasyon kodunu kullanıldı olarak işaretle
$stmt = $conn->prepare("UPDATE activation_codes SET is_used = 1, used_by_id = :user_id, used_at = NOW() WHERE id = :code_id");
$stmt->execute(['user_id' => $user_id, 'code_id' => $code_data['id']]);

echo json_encode(['status' => 'success', 'message' => 'Aboneliğiniz başarıyla yenilendi! Yönlendiriliyorsunuz...']);
?>
