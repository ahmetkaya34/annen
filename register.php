<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['username']) || empty($data['password']) || empty($data['activation_code'])) {
    echo json_encode(['status' => 'error', 'message' => 'Tüm alanlar zorunludur.']);
    exit();
}

$username = $data['username'];
$password = $data['password'];
$activation_code = $data['activation_code'];

// Kullanıcı adı zaten var mı kontrol et
$stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
$stmt->execute(['username' => $username]);
if ($stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Bu kullanıcı adı zaten alınmış.']);
    exit();
}

// Aktivasyon kodu geçerli mi kontrol et
$stmt = $conn->prepare("SELECT id, is_used, role_id_on_use FROM activation_codes WHERE code = :code");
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

// Yeni kullanıcıyı oluştur
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$user_role_id = $code_data['role_id_on_use'];

$stmt = $conn->prepare("INSERT INTO users (username, password, role_id, subscription_expires_at) VALUES (:username, :password, :role_id, DATE_ADD(NOW(), INTERVAL 30 DAY))");
$stmt->execute([
    'username' => $username,
    'password' => $hashed_password,
    'role_id' => $user_role_id
]);
$user_id = $conn->lastInsertId();

// Aktivasyon kodunu kullanıldı olarak işaretle
$stmt = $conn->prepare("UPDATE activation_codes SET is_used = 1, used_by_id = :user_id, used_at = NOW() WHERE id = :code_id");
$stmt->execute(['user_id' => $user_id, 'code_id' => $code_data['id']]);

echo json_encode(['status' => 'success', 'message' => 'Kayıt başarılı! Hesabınız oluşturuldu.']);
?>