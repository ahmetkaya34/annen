<?php
require 'check_auth.php';
require 'sidebar.php';

$my_id = $_SESSION['user_id'];

// Gelen İstekler
$incoming_stmt = $conn->prepare("SELECT u.id, u.username, u.profile_picture FROM friends f JOIN users u ON u.id = f.user_one_id WHERE f.user_two_id = ? AND f.status = 'pending'");
$incoming_stmt->execute([$my_id]);
$incoming_requests = $incoming_stmt->fetchAll(PDO::FETCH_ASSOC);

// Giden İstekler
$outgoing_stmt = $conn->prepare("SELECT u.id, u.username, u.profile_picture FROM friends f JOIN users u ON u.id = f.user_two_id WHERE f.user_one_id = ? AND f.status = 'pending'");
$outgoing_stmt->execute([$my_id]);
$outgoing_requests = $outgoing_stmt->fetchAll(PDO::FETCH_ASSOC);

// Mevcut Arkadaşlar
$friends_stmt = $conn->prepare("SELECT u.id, u.username, u.profile_picture FROM friends f JOIN users u ON u.id = IF(f.user_one_id = ?, f.user_two_id, f.user_one_id) WHERE (f.user_one_id = ? OR f.user_two_id = ?) AND f.status = 'accepted'");
$friends_stmt->execute([$my_id, $my_id, $my_id]);
$friend_list = $friends_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Arkadaşlar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'friends'); ?>
        <main class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6">Arkadaş Yönetimi</h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>

            <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 mb-8">
                <h2 class="text-xl font-semibold mb-4">Arkadaş Ekle</h2>
                <form id="add-friend-form" class="flex items-center gap-4">
                    <input type="text" name="username" class="w-full p-2 bg-gray-700 rounded" placeholder="Eklemek istediğin kullanıcının adı..." required>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">İstek Gönder</button>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Gelen İstekler -->
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <h2 class="text-xl font-semibold mb-4">Gelen İstekler (<?php echo count($incoming_requests); ?>)</h2>
                    <div class="space-y-4">
                        <?php if (empty($incoming_requests)): ?><p class="text-gray-400">Bekleyen arkadaşlık isteğin yok.</p><?php else: ?>
                            <?php foreach($incoming_requests as $req): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center"><img src="uploads/<?php echo htmlspecialchars($req['profile_picture']); ?>" class="w-10 h-10 rounded-full object-cover"><span class="ml-3 font-semibold"><?php echo htmlspecialchars($req['username']); ?></span></div>
                                <div class="flex items-center gap-2">
                                    <button onclick="handleFriendAction(<?php echo $req['id']; ?>, 'accept')" class="p-2 bg-green-600 rounded-full hover:bg-green-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></button>
                                    <button onclick="handleFriendAction(<?php echo $req['id']; ?>, 'decline')" class="p-2 bg-red-600 rounded-full hover:bg-red-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Giden İstekler -->
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <h2 class="text-xl font-semibold mb-4">Gönderilen İstekler (<?php echo count($outgoing_requests); ?>)</h2>
                    <div class="space-y-4">
                        <?php if (empty($outgoing_requests)): ?><p class="text-gray-400">Gönderilmiş isteğin yok.</p><?php else: ?>
                            <?php foreach($outgoing_requests as $req): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center"><img src="uploads/<?php echo htmlspecialchars($req['profile_picture']); ?>" class="w-10 h-10 rounded-full object-cover"><span class="ml-3 font-semibold"><?php echo htmlspecialchars($req['username']); ?></span></div>
                                <button onclick="handleFriendAction(<?php echo $req['id']; ?>, 'withdraw')" class="bg-gray-600 hover:bg-gray-500 text-white text-xs px-3 py-1 rounded-full">Geri Çek</button>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Arkadaşlarım -->
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <h2 class="text-xl font-semibold mb-4">Arkadaşlarım (<?php echo count($friend_list); ?>)</h2>
                    <div class="space-y-4">
                        <?php if (empty($friend_list)): ?><p class="text-gray-400">Henüz arkadaşın yok.</p><?php else: ?>
                            <?php foreach($friend_list as $friend): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center"><img src="uploads/<?php echo htmlspecialchars($friend['profile_picture']); ?>" class="w-10 h-10 rounded-full object-cover"><span class="ml-3 font-semibold"><?php echo htmlspecialchars($friend['username']); ?></span></div>
                                <button onclick="handleFriendAction(<?php echo $friend['id']; ?>, 'remove')" class="bg-red-800 hover:bg-red-700 text-white text-xs px-3 py-1 rounded-full">Kaldır</button>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        const messageArea = document.getElementById('message-area');
        function showMessage(status, text) {
            messageArea.textContent = text;
            messageArea.className = `p-3 rounded-lg mb-6 ${status === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'}`;
            messageArea.classList.remove('hidden');
        }

        document.getElementById('add-friend-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'add');
            const response = await fetch('friend_action.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
            if(result.status === 'success') e.target.reset();
        });

        async function handleFriendAction(targetId, action) {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('target_id', targetId);
            const response = await fetch('friend_action.php', { method: 'POST', body: formData });
            const result = await response.json();
            if(result.status === 'success') {
                window.location.reload();
            } else {
                showMessage(result.status, result.message);
            }
        }
    </script>
</body>
</html>