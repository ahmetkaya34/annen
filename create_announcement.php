<?php
require 'db.php';
header('Content-Type: application/json');

// Güvenlik: Sadece adminler ve yöneticiler duyuru yapabilir.
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] < 3) {
    echo json_encode(['status' => 'error', 'message' => 'Bu işlemi yapmak için yetkiniz yok.']);
    exit();
}

$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$author_id = $_SESSION['user_id'];

if (empty($title) || empty($content)) {
    echo json_encode(['status' => 'error', 'message' => 'Başlık ve içerik boş olamaz.']);
    exit();
}

try {
    $stmt = $conn->prepare("INSERT INTO announcements (title, content, author_id) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content, $author_id]);
    echo json_encode(['status' => 'success', 'message' => 'Duyuru başarıyla yayınlandı.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>