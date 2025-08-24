<?php
require 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Giriş yapmalısınız.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$role_id = $_SESSION['role_id'];

$upload_type = $_POST['upload_type'] ?? '';
if (empty($upload_type) || !isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'Dosya seçilmedi veya yükleme hatası oluştu.']);
    exit();
}

$file = $_FILES['file'];
$target_dir = "uploads/";

// uploads klasörü yoksa veya yazılabilir değilse hata ver
if (!is_dir($target_dir) || !is_writable($target_dir)) {
     echo json_encode(['status' => 'error', 'message' => 'Sunucu Hatası: "uploads" klasörü bulunamadı veya yazma izni yok.']);
    exit();
}

$file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
$new_filename = uniqid('user_'.$user_id.'_', true) . '.' . $file_extension;
$target_file = $target_dir . $new_filename;

if ($file_extension === 'gif' && $role_id < 2) {
    echo json_encode(['status' => 'error', 'message' => 'GIF yüklemek için Premium üye olmalısınız.']);
    exit();
}

$allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($file_extension, $allowed_types)) {
    echo json_encode(['status' => 'error', 'message' => 'Sadece JPG, JPEG, PNG & GIF dosyalarına izin verilir.']);
    exit();
}
if ($file["size"] > 5000000) { // 5MB limit
    echo json_encode(['status' => 'error', 'message' => 'Dosya boyutu çok büyük. (Maks 5MB)']);
    exit();
}

if (move_uploaded_file($file["tmp_name"], $target_file)) {
    $column = $upload_type === 'pfp' ? 'profile_picture' : 'banner';
    $stmt = $conn->prepare("UPDATE users SET $column = :filename WHERE id = :user_id");
    if ($stmt->execute(['filename' => $new_filename, 'user_id' => $user_id])) {
        echo json_encode(['status' => 'success', 'message' => 'Dosya başarıyla yüklendi! Sayfa yenileniyor...']);
    } else {
        unlink($target_file); // Veritabanı hatası olursa yüklenen dosyayı sil
        echo json_encode(['status' => 'error', 'message' => 'Veritabanı güncellenirken bir hata oluştu.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Dosya sunucuya taşınırken bir hata oluştu.']);
}
?>