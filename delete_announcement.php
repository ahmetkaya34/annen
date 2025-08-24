<?php
require 'db.php';
header('Content-Type: application/json');

// Güvenlik: Sadece adminler ve yöneticiler duyuru silebilir.
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] < 3) {
    echo json_encode(['status' => 'error', 'message' => 'Bu işlemi yapmak için yetkiniz yok.']);
    exit();
}

$announcement_id = $_POST['id'] ?? 0;

if (empty($announcement_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Geçersiz duyuru ID.']);
    exit();
}

try {
    $stmt = $conn->prepare("DELETE FROM announcements WHERE id = ?");
    if ($stmt->execute([$announcement_id])) {
        echo json_encode(['status' => 'success', 'message' => 'Duyuru başarıyla kaldırıldı.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Duyuru kaldırılırken bir hata oluştu.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>