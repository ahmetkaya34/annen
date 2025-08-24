<?php
// 1. GÜVENLİK KONTROLÜ VE BAĞLANTI
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$servername="localhost"; $username="u127683734_excode"; $password="Fatihs1ker@"; $dbname="u127683734_excode";
try { $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password); $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); } catch(PDOException $e) { die('Veritabanı bağlantı hatası: ' . $e->getMessage());}
if (!isset($_SESSION['user_id'])) { header("Location: index.html"); exit(); }
// BAN KONTROLÜ... (Gerekli tüm kontroller burada)
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Market</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-image: url('kari.png'); background-size: cover; background-position: center; background-attachment: fixed; }
        .backdrop-blur-xl { backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php
        // Sidebar'ı doğrudan burada oluşturuyoruz
        $stmt_sidebar = $conn->prepare("SELECT u.username, u.profile_picture, u.balance, r.badge_html FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = :user_id");
        $stmt_sidebar->execute(['user_id' => $_SESSION['user_id']]);
        $user_sidebar = $stmt_sidebar->fetch(PDO::FETCH_ASSOC);
        $username_sidebar = htmlspecialchars($user_sidebar['username']);
        $badge_sidebar = $user_sidebar['badge_html'];
        $pfp_sidebar = htmlspecialchars($user_sidebar['profile_picture']);
        $balance_sidebar = number_format($user_sidebar['balance'], 2);
        ?>
        <aside class="w-64 bg-gray-900/70 backdrop-blur-xl flex-shrink-0 h-full z-20 border-r border-gray-700/50">
            <!-- Sidebar HTML Kodu -->
            <div class="flex flex-col h-full">
                <div class="h-20 flex items-center justify-center border-b border-gray-700/50"><h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500 tracking-wider">excode</h1></div>
                <div class="p-4 border-b border-gray-700/50">
                    <div class="flex items-center"><img src="uploads/<?php echo $pfp_sidebar; ?>" alt="Profil" class="w-12 h-12 rounded-md border-2 border-gray-600 object-cover"><div class="ml-3"><h2 class="font-semibold text-white"><?php echo $username_sidebar; ?></h2><div class="mt-1"><?php echo $badge_sidebar; ?></div></div></div>
                    <div class="mt-3 text-center bg-gray-800/50 p-2 rounded-lg"><span class="text-sm text-gray-400">Bakiye:</span><span class="font-bold text-green-400"><?php echo $balance_sidebar; ?> TL</span></div>
                </div>
                <nav class="flex-1 px-4 py-6 space-y-4">
                    <div><span class="px-4 text-xs text-gray-500 font-semibold uppercase">Panel</span><div class="mt-2 space-y-2">
                        <a href="dashboard.php" class="flex items-center px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white">Ana Sayfa</a>
                        <a href="market.php" class="flex items-center px-4 py-2 rounded-lg text-white bg-purple-600/30">Market</a>
                        <a href="settings.php" class="flex items-center px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white">Ayarlar</a>
                    </div></div>
                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] >= 3): ?>
                    <div><span class="px-4 text-xs text-gray-500 font-semibold uppercase">Yönetim</span><div class="mt-2 space-y-2">
                        <a href="users.php" class="flex items-center px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white">Kullanıcılar</a>
                        <a href="admin.php" class="flex items-center px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white">Aktivasyon Kodları</a>
                    </div></div>
                    <?php endif; ?>
                </nav>
                <div class="px-4 py-6 mt-auto border-t border-gray-700/50"><div class="flex items-center justify-between"><a href="logout.php" class="flex items-center px-4 py-2 text-gray-300 hover:bg-red-600/50 hover:text-white rounded-lg">Çıkış Yap</a><a href="https://t.me/+nIaJD_Dv9AcxZWIx" target="_blank" class="text-gray-400 hover:text-white"><svg class="w-7 h-7" fill="none" viewBox="0 0 24 24"><path d="M15 10L11 14L17 20L21 4L3 11L7 13L9 19L12 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div>
            </div>
        </aside>
        <main class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6">Market</h1>
            <div id="message-area" class="p-3 rounded-lg mb-6 hidden"></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-800/50 backdrop-blur-xl p-6 rounded-xl border border-gray-700/50 text-center flex flex-col">
                    <h2 class="text-xl font-bold text-purple-400">Premium Üyelik</h2>
                    <p class="text-gray-400 my-2 flex-grow">1 Aylık Premium Üyelik ile GIF yükleme gibi özel özelliklere erişin.</p>
                    <p class="text-2xl font-bold text-white mb-4">150.00 TL</p>
                    <button id="buy-premium-btn" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Satın Al</button>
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
        document.getElementById('buy-premium-btn').addEventListener('click', async () => {
            if (!confirm('150.00 TL karşılığında Premium üyelik almak istediğinizden emin misiniz?')) return;
            const response = await fetch('buy_premium.php', { method: 'POST' });
            const result = await response.json();
            showMessage(result.status, result.message);
            if (result.status === 'success') {
                setTimeout(() => { window.location.reload(); }, 2000);
            }
        });
    </script>
</body>
</html>