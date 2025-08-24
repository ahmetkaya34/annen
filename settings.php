<?php
require 'check_auth.php';
require 'sidebar.php';
$user_role_id = $_SESSION['role_id'];

$stmt_settings = $conn->prepare("SELECT status_message, allow_friend_requests, message_privacy, banner FROM users WHERE id = ?");
$stmt_settings->execute([$_SESSION['user_id']]);
$settings = $stmt_settings->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ayarlar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'settings'); ?>
        <main class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6">Profil Ayarları</h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>

            <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 mb-8">
                <h2 class="text-xl font-semibold mb-4">Durum Mesajı</h2>
                <form id="status-form" class="space-y-4 max-w-sm">
                    <input type="text" name="status_message" class="w-full p-2 bg-gray-700 rounded" value="<?php echo htmlspecialchars($settings['status_message']); ?>" placeholder="Bir durum mesajı gir..." maxlength="128">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Durumu Kaydet</button>
                </form>
            </div>
            
            <?php if ($user_role_id >= 2): ?>
            <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 mb-8">
                <h2 class="text-xl font-semibold mb-4">Profil Kişiselleştirme (Premium)</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <form id="pfp-form">
                        <label class="block mb-2 text-sm font-medium text-gray-400">Profil Fotoğrafı</label>
                        <img id="pfp-preview" src="uploads/<?php echo $sidebar_pfp; ?>" class="w-24 h-24 rounded-full object-cover mb-2 border-4 border-gray-600">
                        <input type="file" name="file" id="pfp-input" class="hidden" accept="image/png, image/jpeg, image/gif">
                        <input type="hidden" name="upload_type" value="pfp">
                        <button type="button" onclick="document.getElementById('pfp-input').click()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Yükle</button>
                    </form>
                    <form id="banner-form">
                        <label class="block mb-2 text-sm font-medium text-gray-400">Banner</label>
                        <img id="banner-preview" src="uploads/<?php echo htmlspecialchars($settings['banner']); ?>" class="w-full h-32 object-cover rounded-md mb-2 border-2 border-gray-700">
                        <input type="file" name="file" id="banner-input" class="hidden" accept="image/png, image/jpeg, image/gif">
                        <input type="hidden" name="upload_type" value="banner">
                        <button type="button" onclick="document.getElementById('banner-input').click()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Yükle</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <h2 class="text-xl font-semibold mb-4">Şifre Değiştir</h2>
                    <form id="password-form" class="space-y-4 max-w-sm">
                        <input type="password" name="current_password" placeholder="Mevcut Şifre" class="w-full p-2 bg-gray-700 rounded" required>
                        <input type="password" name="new_password" placeholder="Yeni Şifre" class="w-full p-2 bg-gray-700 rounded" required>
                        <input type="password" name="confirm_password" placeholder="Yeni Şifre (Tekrar)" class="w-full p-2 bg-gray-700 rounded" required>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Güncelle</button>
                    </form>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                    <h2 class="text-xl font-semibold mb-4">Gizlilik Ayarları</h2>
                    <form id="privacy-form" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Arkadaşlık istekleri</label>
                            <select name="allow_friend_requests" class="w-full p-2 bg-gray-700 rounded mt-1">
                                <option value="1" <?php if($settings['allow_friend_requests'] == 1) echo 'selected'; ?>>Açık</option>
                                <option value="0" <?php if($settings['allow_friend_requests'] == 0) echo 'selected'; ?>>Kapalı</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Özel mesajlar</label>
                            <select name="message_privacy" class="w-full p-2 bg-gray-700 rounded mt-1">
                                <option value="everyone" <?php if($settings['message_privacy'] == 'everyone') echo 'selected'; ?>>Herkesten</option>
                                <option value="friends_only" <?php if($settings['message_privacy'] == 'friends_only') echo 'selected'; ?>>Sadece Arkadaşlardan</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Kaydet</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script>
        const pfpInput = document.getElementById('pfp-input');
        const bannerInput = document.getElementById('banner-input');
        const messageArea = document.getElementById('message-area');

        function showMessage(status, text) {
            messageArea.textContent = text;
            messageArea.className = `p-3 rounded-lg mb-6 ${status === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'}`;
            messageArea.classList.remove('hidden');
        }

        async function handleUpload(form) {
            const formData = new FormData(form);
            const response = await fetch('upload.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
            if (result.status === 'success') {
                setTimeout(() => { window.location.reload(); }, 1500);
            }
        }

        if(pfpInput) pfpInput.addEventListener('change', () => handleUpload(document.getElementById('pfp-form')));
        if(bannerInput) bannerInput.addEventListener('change', () => handleUpload(document.getElementById('banner-form')));

        document.getElementById('password-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'update_password');
            const response = await fetch('update_settings.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
            if (result.status === 'success') e.target.reset();
        });

        document.getElementById('status-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'update_status');
            const response = await fetch('update_settings.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
        });

        document.getElementById('privacy-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'update_privacy');
            const response = await fetch('update_settings.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
        });
    </script>
</body>
</html>