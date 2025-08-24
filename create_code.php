<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] < 3) {
    echo json_encode(['status' => 'error', 'message' => 'Yetkiniz yok.']);
    exit();
}

require 'db.php';

$prefix = !empty($_POST['code_prefix']) ? strtoupper($_POST['code_prefix']) : 'CODE';
$role_id = $_POST['role_id'] ?? 1;

// Rastgele benzersiz bir kod oluştur
$random_part = substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ', 10)), 0, 10);
$new_code = $prefix . '-' . $random_part;

try {
    $stmt = $conn->prepare("INSERT INTO activation_codes (code, role_id_on_use) VALUES (:code, :role_id)");
    $stmt->execute(['code' => $new_code, 'role_id' => $role_id]);
    echo json_encode(['status' => 'success', 'message' => "Kod başarıyla oluşturuldu: $new_code"]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Kod oluşturulurken bir hata oluştu.']);
}
?>
