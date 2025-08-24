<?php
require 'db.php';
require 'sidebar.php';
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] < 3) { header("Location: dashboard.php"); exit(); }
$users = $conn->query("SELECT u.id, u.username, u.profile_picture, r.badge_html, u.subscription_expires_at FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcılar</title>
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
            <h1 class="text-3xl font-bold mb-6">Kullanıcı Yönetimi</h1>
            <div class="bg-gray-800/50 backdrop-blur-xl rounded-xl border border-gray-700/50 overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Kullanıcı</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Rozet</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Abonelik</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-300 divide-y divide-gray-700">
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="px-6 py-4"><div class="flex items-center"><div class="flex-shrink-0 h-10 w-10"><img class="h-10 w-10 rounded-full object-cover" src="uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt=""></div><div class="ml-4"><div class="text-sm font-medium text-white"><?php echo htmlspecialchars($user['username']); ?></div></div></div></td>
                                <td class="px-6 py-4"><?php echo $user['badge_html']; ?></td>
                                <td class="px-6 py-4 text-sm"><?php $expires_at = new DateTime($user['subscription_expires_at']); $now = new DateTime(); if ($expires_at < $now) { echo '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-300">Süresi Doldu</span>'; } else { echo '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Aktif</span>'; } ?></td>
                                <td class="px-6 py-4 text-sm font-medium"><a href="edit_user.php?id=<?php echo $user['id']; ?>" class="text-purple-400 hover:text-purple-300">Düzenle</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>