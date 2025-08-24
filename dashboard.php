<?php
require 'check_auth.php';
require 'sidebar.php';

try {
    $total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $active_today = $conn->query("SELECT COUNT(*) FROM users WHERE last_login >= CURDATE()")->fetchColumn();
    $last_login_user_stmt = $conn->query("SELECT u.username, u.profile_picture, r.badge_html FROM users u JOIN roles r ON u.role_id = r.id WHERE u.last_login IS NOT NULL ORDER BY u.last_login DESC LIMIT 1");
    $last_login_user = $last_login_user_stmt->fetch(PDO::FETCH_ASSOC);
    $announcements = $conn->query("SELECT a.id, a.title, a.content, a.created_at, u.username as author FROM announcements a JOIN users u ON a.author_id = u.id ORDER BY a.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı Hatası: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ana Sayfa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'dashboard'); ?>
        <main class="flex-1 p-8 overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <p class="text-gray-400 text-sm">Toplam Kullanıcı</p>
                    <p class="text-2xl font-bold text-white"><?php echo $total_users; ?></p>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <p class="text-gray-400 text-sm">Bugün Aktif Olanlar</p>
                    <p class="text-2xl font-bold text-white"><?php echo $active_today; ?></p>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <p class="text-gray-400 text-sm mb-2">Son Giriş Yapan</p>
                    <?php if ($last_login_user): ?>
                    <div class="flex items-center">
                        <img class="h-10 w-10 rounded-full object-cover" src="uploads/<?php echo htmlspecialchars($last_login_user['profile_picture']); ?>" alt="">
                        <div class="ml-3">
                            <div class="text-sm font-medium text-white"><?php echo htmlspecialchars($last_login_user['username']); ?></div>
                            <div><?php echo $last_login_user['badge_html']; ?></div>
                        </div>
                    </div>
                    <?php else: ?>
                    <p class="text-white">Henüz giriş yapan yok.</p>
                    <?php endif; ?>
                </div>
            </div>
            <h1 class="text-3xl font-bold mb-6">Duyurular</h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>
            <div id="announcements-container" class="space-y-6">
                <?php if (empty($announcements)): ?>
                    <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50"><p class="text-center text-gray-400">Henüz yayınlanmış bir duyuru yok.</p></div>
                <?php else: ?>
                    <?php foreach ($announcements as $ann): ?>
                    <div class="announcement-card bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-xl font-semibold text-purple-300"><?php echo htmlspecialchars($ann['title']); ?></h2>
                                <p class="text-sm text-gray-400 mt-1">Yayınlayan: <?php echo htmlspecialchars($ann['author']); ?> - <span class="text-xs"><?php echo date('d M Y, H:i', strtotime($ann['created_at'])); ?></span></p>
                            </div>
                            <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] >= 3): ?>
                            <button onclick="deleteAnnouncement(<?php echo $ann['id']; ?>, this)" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-3 rounded-md text-sm">Kaldır</button>
                            <?php endif; ?>
                        </div>
                        <p class="text-gray-300 whitespace-pre-wrap mt-4"><?php echo htmlspecialchars($ann['content']); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script>
        const messageArea = document.getElementById('message-area');
        function showMessage(status, text) {
            messageArea.textContent = text;
            messageArea.className = `p-3 rounded-lg mb-6 ${status === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'}`;
            messageArea.classList.remove('hidden');
            setTimeout(() => { messageArea.classList.add('hidden'); }, 3000);
        }
        async function deleteAnnouncement(id, buttonElement) {
            if (!confirm('Bu duyuruyu kalıcı olarak silmek istediğinizden emin misiniz?')) return;
            const formData = new FormData();
            formData.append('id', id);
            const response = await fetch('delete_announcement.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
            if (result.status === 'success') {
                const card = buttonElement.closest('.announcement-card');
                card.style.transition = 'opacity 0.5s';
                card.style.opacity = '0';
                setTimeout(() => { card.remove(); }, 500);
            }
        }
    </script>
</body>
</html>