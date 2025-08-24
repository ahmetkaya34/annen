<?php
require 'check_auth.php';

$last_id = $_GET['last_id'] ?? 0;
$receiver_id = $_GET['receiver_id'] ?? 0; // 0 = Genel Sohbet

try {
    $stmt = $conn->prepare("
        SELECT m.id, m.message, m.created_at, u.username, u.profile_picture, r.badge_html 
        FROM private_messages m 
        JOIN users u ON m.sender_id = u.id 
        JOIN roles r ON u.role_id = r.id 
        WHERE m.receiver_id = :receiver_id AND m.id > :last_id
        ORDER BY m.created_at ASC
    ");
    $stmt->execute(['receiver_id' => $receiver_id, 'last_id' => $last_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Yeni mesajları HTML olarak hazırla
    foreach ($messages as $msg) {
        $username = htmlspecialchars($msg['username']);
        $pfp = htmlspecialchars($msg['profile_picture']);
        $badge = $msg['badge_html'];
        $message_text = htmlspecialchars($msg['message']);
        $time = date('H:i', strtotime($msg['created_at']));

        echo "<div class='flex items-start' data-message-id='{$msg['id']}'>";
        echo "    <img src='uploads/{$pfp}' class='w-10 h-10 rounded-full object-cover'>";
        echo "    <div class='ml-3'>";
        echo "        <p class='font-semibold text-white'>{$username} {$badge} <span class='text-xs text-gray-500 ml-2'>{$time}</span></p>";
        echo "        <p class='text-gray-300'>{$message_text}</p>";
        echo "    </div>";
        echo "</div>";
    }

} catch (PDOException $e) {
    // Hata olursa boş döndür.
}
?>