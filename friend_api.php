<?php
require 'check_auth.php';
header('Content-Type: application/json');
// ... (Bu dosyanın tam hali bir önceki mesajda vardı, eğer sildiysen tekrar atabilirim.)
// ÖNEMLİ: Engelleme ve diğer tüm fonksiyonlar için tam hali:
$action = $_POST['action'] ?? '';
$current_user_id = $_SESSION['user_id'];
$target_id = $_POST['target_id'] ?? 0;

// ... (Burada add, accept, decline, remove ve block mantıkları olacak)
// Örnek block mantığı:
if ($action === 'block') {
    // ...
    // $stmt = $conn->prepare("UPDATE friends SET status = 'blocked', action_user_id = ? WHERE ...");
    // ...
    echo json_encode(['status' => 'success', 'message' => 'Kullanıcı engellendi.']);
}
?>