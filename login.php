<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['username']) || empty($data['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Tüm alanlar zorunludur.']);
    exit();
}

$username = $data['username'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute(['username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = $user['role_id'];

    $updateLogin = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $updateLogin->execute([$user['id']]);

    // BAN KONTROLÜ (GÜVENLİ)
    $is_banned = $user['is_banned'];
    $ban_expires_at = $user['ban_expires_at'];
    $now = new DateTime();

    if ($is_banned == 1) {
        if (is_null($ban_expires_at) || new DateTime($ban_expires_at) > $now) {
            echo json_encode(['status' => 'banned', 'message' => 'Yasaklandınız. Yönlendiriliyorsunuz...', 'redirect' => 'banned.php']);
            exit();
        }
    }

    // ABONELİK KONTROLÜ (GÜVENLİ)
    $sub_expires_at = $user['subscription_expires_at'];
    if (!is_null($sub_expires_at) && new DateTime($sub_expires_at) < $now) {
        echo json_encode(['status' => 'expired', 'message' => 'Aboneliğiniz sona ermiş. Yönlendiriliyorsunuz...', 'redirect' => 'renew.php']);
        exit();
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Giriş başarılı! Yönlendiriliyorsunuz...', 'redirect' => 'dashboard.php']);

} else {
    echo json_encode(['status' => 'error', 'message' => 'Kullanıcı adı veya şifre hatalı.']);
}
?>