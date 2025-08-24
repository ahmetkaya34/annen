<?php
require 'check_auth.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$my_id = $_SESSION['user_id'];

try {
    switch ($action) {
        case 'fetch_messages':
            $chat_with_id = $_GET['chat_with_id'] ?? 0;
            $last_id = $_GET['last_id'] ?? 0;
            
            if ($chat_with_id == 0) { // Genel Sohbet
                $stmt = $conn->prepare("SELECT m.id, m.message, m.message_type, m.is_deleted, m.sender_id, m.created_at, u.username, u.profile_picture, r.badge_html FROM private_messages m JOIN users u ON m.sender_id = u.id JOIN roles r ON u.role_id = r.id WHERE m.receiver_id = 0 AND m.id > ? ORDER BY m.created_at ASC");
                $stmt->execute([$last_id]);
            } else { // Özel Mesaj
                $stmt = $conn->prepare("SELECT m.id, m.message, m.message_type, m.is_deleted, m.sender_id, m.created_at, u.username, u.profile_picture, r.badge_html FROM private_messages m JOIN users u ON m.sender_id = u.id JOIN roles r ON u.role_id = r.id WHERE ((m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)) AND m.id > ? ORDER BY m.created_at ASC");
                $stmt->execute([$my_id, $chat_with_id, $chat_with_id, $my_id, $last_id]);
            }
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'success', 'messages' => $messages]);
            break;

        case 'send_message':
            $receiver_id = $_POST['receiver_id'] ?? 0;
            $message = trim($_POST['message'] ?? '');
            $message_type = $_POST['message_type'] ?? 'text';
            
            if (!empty($message)) {
                $stmt = $conn->prepare("INSERT INTO private_messages (sender_id, receiver_id, message, message_type) VALUES (?, ?, ?, ?)");
                $stmt->execute([$my_id, $receiver_id, $message, $message_type]);
                echo json_encode(['status' => 'success']);
            }
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>