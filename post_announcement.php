<?php
require 'check_auth.php';
// GÜVENLİK KONTROLÜ: Sadece Admin ve Yöneticiler erişebilir.
if ($_SESSION['role_id'] < 3) {
    header("Location: dashboard.php");
    exit();
}
require 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Duyuru Yap</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'post_announcement'); ?>
        <main class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6">Yeni Duyuru Oluştur</h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>
            
            <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 max-w-2xl">
                <form id="announcement-form" class="space-y-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-1">Duyuru Başlığı</label>
                        <input type="text" id="title" name="title" placeholder="Örn: Yeni Güncelleme Geldi!" class="w-full p-2 bg-gray-700 rounded border border-gray-600 focus:ring-purple-500 focus:border-purple-500" required>
                    </div>
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-300 mb-1">Duyuru İçeriği</label>
                        <textarea id="content" name="content" placeholder="Duyurunun detaylarını buraya yazın..." class="w-full p-2 bg-gray-700 rounded border border-gray-600 focus:ring-purple-500 focus:border-purple-500" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors">Duyuruyu Yayınla</button>
                </form>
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

        document.getElementById('announcement-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            const response = await fetch('create_announcement.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);

            if (result.status === 'success') {
                form.reset();
            }
        });
    </script>
</body>
</html>