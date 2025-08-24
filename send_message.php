<?php
require 'check_auth.php'; // Güvenlik ve session kontrolü

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    $receiver_id = $_POST['receiver_id'] ?? 0; // 0 = Genel Sohbet
    $sender_id = $_SESSION['user_id'];

    if (!empty($message)) {
        try {
            $stmt = $conn->prepare("INSERT INTO private_messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
            $stmt->execute([$sender_id, $receiver_id, $message]);
            // Başarılı olursa bir şey döndürmeye gerek yok, client zaten mesajı gönderdi.
        } catch (PDOException $e) {
            // Hata olursa loglayabiliriz ama client'a bir şey göndermiyoruz.
        }
    }
}
?>