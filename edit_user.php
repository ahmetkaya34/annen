<?php
require 'db.php';
require 'sidebar.php';
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] < 3) { header("Location: dashboard.php"); exit(); }
if (!isset($_GET['id'])) { header("Location: users.php"); exit(); }

$user_id = $_GET['id'];
$stmt = $conn->prepare("SELECT u.*, ac.code FROM users u LEFT JOIN activation_codes ac ON u.id = ac.used_by_id WHERE u.id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) { header("Location: users.php"); exit(); }

$roles = $conn->query("SELECT * FROM roles")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcıyı Düzenle</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'users'); ?>
        <main class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6">Kullanıcıyı Düzenle: <?php echo htmlspecialchars($user['username']); ?></h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Sol Sütun -->
                <div>
                    <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 mb-8">
                        <h2 class="text-xl font-semibold mb-4">Rolü Güncelle</h2>
                        <form id="role-form" class="flex items-center gap-4">
                            <input type="hidden" name="action" value="update_role">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <select name="role_id" class="w-full p-2 bg-gray-700 rounded">
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>" <?php if($user['role_id'] == $role['id']) echo 'selected'; ?>><?php echo htmlspecialchars($role['role_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Güncelle</button>
                        </form>
                    </div>

                    <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                        <h2 class="text-xl font-semibold mb-4">Diğer İşlemler</h2>
                        <div class="space-y-4">
                            <p><strong>Kayıt Aktivasyon Kodu:</strong> <span class="font-mono text-yellow-400"><?php echo htmlspecialchars($user['code'] ?? 'Bulunamadı'); ?></span></p>
                            <p><strong>Abonelik Bitiş:</strong> <span class="text-cyan-400"><?php echo $user['subscription_expires_at']; ?></span></p>
                            <div class="flex flex-wrap gap-4">
                                <button onclick="handleAction('terminate_sub')" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Aboneliği Bitir</button>
                                <button onclick="handleAction('delete_user')" class="bg-red-800 hover:bg-red-900 text-white font-bold py-2 px-4 rounded">Hesabı Sil</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Sağ Sütun -->
                <div>
                    <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 mb-8">
                        <h2 class="text-xl font-semibold mb-4">Bakiye İşlemleri</h2>
                        <p class="mb-2">Mevcut Bakiye: <span class="font-bold text-green-400"><?php echo number_format($user['balance'], 2); ?> TL</span></p>
                        <form id="balance-form" class="flex items-center gap-4">
                            <input type="hidden" name="action" value="add_balance">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <input type="number" name="amount" placeholder="Eklenecek Tutar" class="w-full p-2 bg-gray-700 rounded" step="0.01" required>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Ekle</button>
                        </form>
                    </div>
                    <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50">
                        <h2 class="text-xl font-semibold mb-4">Yasaklama İşlemleri</h2>
                        <form id="ban-form" class="space-y-4">
                            <input type="number" id="ban_days" placeholder="Süre (gün)" class="w-full p-2 bg-gray-700 rounded">
                            <button type="button" onclick="handleAction('temp_ban')" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Süreli Yasakla</button>
                        </form>
                        <div class="mt-4 flex flex-col space-y-2">
                            <button onclick="handleAction('perm_ban')" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Kalıcı Yasakla</button>
                            <button onclick="handleAction('unban')" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded">Yasağı Kaldır</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        const messageArea = document.getElementById('message-area');
        const userId = <?php echo $user['id']; ?>;

        function showMessage(status, text) {
            messageArea.textContent = text;
            messageArea.className = `p-3 rounded-lg mb-6 ${status === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'}`;
            messageArea.classList.remove('hidden');
        }

        document.getElementById('role-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const response = await fetch('update_user.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
        });

        document.getElementById('balance-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const response = await fetch('update_user.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);
            if (result.status === 'success') { window.location.reload(); }
        });

        async function handleAction(action) {
            let formData = new FormData();
            formData.append('action', action);
            formData.append('user_id', userId);

            if (action === 'temp_ban') {
                const days = document.getElementById('ban_days').value;
                if (!days || days <= 0) {
                    showMessage('error', 'Lütfen geçerli bir gün sayısı girin.');
                    return;
                }
                formData.append('days', days);
            }
            
            const confirmationText = action === 'delete_user' ? 'Bu kullanıcıyı kalıcı olarak silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.' : 'Bu işlemi onaylıyor musunuz?';
            if (!confirm(confirmationText)) return;

            const response = await fetch('update_user.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);

            if (result.status === 'success' && action === 'delete_user') {
                setTimeout(() => window.location.href = 'users.php', 2000);
            } else if (result.status === 'success') {
                setTimeout(() => window.location.reload(), 1500);
            }
        }
    </script>
</body>
</html>