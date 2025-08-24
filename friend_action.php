<?php
require 'check_auth.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$current_user_id = $_SESSION['user_id'];

try {
    if ($action === 'add') {
        $username_to_add = $_POST['username'];
        if ($username_to_add === $_SESSION['username']) { echo json_encode(['status' => 'error', 'message' => 'Kendini arkadaş olarak ekleyemezsin.']); exit(); }
        
        $stmt = $conn->prepare("SELECT id, allow_friend_requests FROM users WHERE username = ?");
        $stmt->execute([$username_to_add]);
        $target_user = $stmt->fetch();

        if (!$target_user) { echo json_encode(['status' => 'error', 'message' => 'Kullanıcı bulunamadı.']); exit(); }
        if ($target_user['allow_friend_requests'] == 0) { echo json_encode(['status' => 'error', 'message' => 'Bu kullanıcı arkadaşlık isteklerini kabul etmiyor.']); exit(); }
        
        $target_user_id = $target_user['id'];
        
        // Mevcut bir ilişki var mı kontrol et
        $check_stmt = $conn->prepare("SELECT * FROM friends WHERE (user_one_id = ? AND user_two_id = ?) OR (user_one_id = ? AND user_two_id = ?)");
        $check_stmt->execute([$current_user_id, $target_user_id, $target_user_id, $current_user_id]);
        if ($check_stmt->fetch()) { echo json_encode(['status' => 'error', 'message' => 'Bu kullanıcı ile zaten bir isteğiniz veya arkadaşlığınız var.']); exit(); }

        // İstek gönder
        $insert_stmt = $conn->prepare("INSERT INTO friends (user_one_id, user_two_id, status, action_user_id) VALUES (?, ?, 'pending', ?)");
        $insert_stmt->execute([$current_user_id, $target_user_id, $current_user_id]);
        echo json_encode(['status' => 'success', 'message' => 'Arkadaşlık isteği gönderildi.']);

    } elseif ($action === 'accept') {
        $sender_id = $_POST['target_id'];
        $stmt = $conn->prepare("UPDATE friends SET status = 'accepted', action_user_id = ? WHERE user_one_id = ? AND user_two_id = ? AND status = 'pending'");
        $stmt->execute([$current_user_id, $sender_id, $current_user_id]);
        echo json_encode(['status' => 'success']);

    } elseif ($action === 'decline' || $action === 'withdraw') {
        $target_id = $_POST['target_id'];
        // Decline: user_one = target, user_two = me | Withdraw: user_one = me, user_two = target
        $stmt = $conn->prepare("DELETE FROM friends WHERE (user_one_id = ? AND user_two_id = ?) OR (user_one_id = ? AND user_two_id = ?)");
        $stmt->execute([$target_id, $current_user_id, $current_user_id, $target_id]);
        echo json_encode(['status' => 'success']);

    } elseif ($action === 'remove') {
        $target_id = $_POST['target_id'];
        $stmt = $conn->prepare("DELETE FROM friends WHERE ((user_one_id = ? AND user_two_id = ?) OR (user_one_id = ? AND user_two_id = ?)) AND status = 'accepted'");
        $stmt->execute([$current_user_id, $target_id, $target_id, $current_user_id]);
        echo json_encode(['status' => 'success']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>