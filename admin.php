<?php
require 'check_auth.php';
require 'sidebar.php';
// GÜVENLİK KONTROLÜ: Sadece Admin ve Yöneticiler erişebilir.
if ($_SESSION['role_id'] < 3) {
    header("Location: dashboard.php");
    exit();
}

// Formlarda kullanılacak rolleri ve mevcut kodları çek
$roles = $conn->query("SELECT id, role_name FROM roles ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$codes = $conn->query("
    SELECT ac.code, ac.is_used, r.role_name, u.username as used_by
    FROM activation_codes ac
    JOIN roles r ON ac.role_id_on_use = r.id
    LEFT JOIN users u ON ac.used_by_id = u.id
    ORDER BY ac.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Aktivasyon Kodları</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'admin'); ?>
        <main class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6">Aktivasyon Kodu Yönetimi</h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>
            
            <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 space-y-6">
                <div>
                    <h2 class="text-xl font-semibold mb-4">Yeni Aktivasyon Kodu Oluştur</h2>
                    <form id="create-code-form" class="flex flex-col sm:flex-row items-center gap-4">
                        <input type="text" name="code_prefix" class="w-full sm:w-auto flex-grow p-2 bg-gray-700 rounded border border-gray-600 focus:ring-purple-500 focus:border-purple-500" placeholder="Kod Ön Eki (örn: PREMIUM)">
                        <select name="role_id" class="w-full sm:w-auto p-2 bg-gray-700 rounded border border-gray-600 focus:ring-purple-500 focus:border-purple-500">
                            <?php foreach ($roles as $role): ?>
                                <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['role_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="w-full sm:w-auto bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition-colors">Oluştur</button>
                    </form>
                </div>
                <div>
                    <h2 class="text-xl font-semibold mb-4">Mevcut Kodlar</h2>
                    <div class="overflow-auto max-h-96 border border-gray-700 rounded-lg">
                        <table class="min-w-full">
                            <thead class="sticky top-0 bg-gray-800/80 backdrop-blur-sm">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Kod</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Rol</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Durum</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-300 divide-y divide-gray-700">
                                <?php if (empty($codes)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-gray-500">Oluşturulmuş aktivasyon kodu yok.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($codes as $code): ?>
                                        <tr>
                                            <td class="px-4 py-2 font-mono text-sm"><?php echo htmlspecialchars($code['code']); ?></td>
                                            <td class="px-4 py-2 text-sm"><?php echo htmlspecialchars($code['role_name']); ?></td>
                                            <td class="px-4 py-2 text-sm">
                                                <?php if ($code['is_used']): ?>
                                                    <span class="text-red-400">Kullanıldı (<?php echo htmlspecialchars($code['used_by'] ?? ''); ?>)</span>
                                                <?php else: ?>
                                                    <span class="text-green-400">Aktif</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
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

        document.getElementById('create-code-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            
            const response = await fetch('create_code.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage(result.status, result.message);

            if (result.status === 'success') {
                setTimeout(() => window.location.reload(), 1500);
            }
        });
    </script>
</body>
</html>