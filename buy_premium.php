<?php
require 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Bu işlem için giriş yapmalısınız.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$premium_cost = 150.00;
$premium_role_id = 2;

try {
    $stmt = $conn->prepare("SELECT balance, role_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'Kullanıcı bulunamadı.']);
        exit();
    }

    if ($user['role_id'] >= $premium_role_id) {
        echo json_encode(['status' => 'error', 'message' => 'Zaten Premium veya daha üst bir role sahipsiniz.']);
        exit();
    }

    if ($user['balance'] < $premium_cost) {
        echo json_encode(['status' => 'error', 'message' => 'Yetersiz bakiye.']);
        exit();
    }

    // Bakiye düşürme ve rolü güncelleme
    $stmt = $conn->prepare("UPDATE users SET balance = balance - ?, role_id = ? WHERE id = ?");
    if ($stmt->execute([$premium_cost, $premium_role_id, $user_id])) {
        $_SESSION['role_id'] = $premium_role_id; // Session'ı da anında güncelle
        echo json_encode(['status' => 'success', 'message' => 'Premium üyelik başarıyla satın alındı! Sayfa yenileniyor...']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'İşlem sırasında bir hata oluştu.']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>