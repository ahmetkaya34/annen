<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.html"); exit(); }

$stmt = $conn->prepare("SELECT username, ban_expires_at, balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$ban_message = is_null($user['ban_expires_at']) ? "Sınırsız olarak yasaklandınız." : date('d M Y, H:i', strtotime($user['ban_expires_at'])) . " tarihine kadar yasaklandınız.";
$unban_cost = 100.00;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yasaklandınız</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .video-background { position: fixed; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
        .video-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); z-index: -1; }
    </style>
</head>
<body class="bg-black text-white">
    <div class="video-overlay"></div>
    <video playsinline autoplay muted loop class="video-background"><source src="ban.mp4" type="video/mp4"></video>
    <audio autoplay loop><source src="ban.mp3" type="audio/mpeg"></audio>

    <div class="min-h-screen flex flex-col items-center justify-center text-center p-4">
        <h1 class="text-6xl font-bold text-red-500 drop-shadow-lg">YASAKLANDINIZ</h1>
        <p class="text-xl mt-4 text-gray-300"><?php echo htmlspecialchars($user['username']); ?>, erişimin engellendi.</p>
        <p class="text-lg mt-2 text-yellow-400"><?php echo $ban_message; ?></p>
        
        <div class="mt-8 bg-gray-800/50 backdrop-blur-md p-6 rounded-lg max-w-sm w-full">
            <h2 class="text-lg font-semibold">Yasağını Kaldır</h2>
            <p class="text-gray-400 mt-2">Mevcut Bakiyen: <span class="font-bold text-white"><?php echo number_format($user['balance'], 2); ?> TL</span></p>
            <p class="text-gray-400">Gerekli Bakiye: <span class="font-bold text-white"><?php echo number_format($unban_cost, 2); ?> TL</span></p>
            <?php if ($user['balance'] >= $unban_cost): ?>
                <form action="unban_with_balance.php" method="POST">
                    <button type="submit" class="mt-4 w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition-colors">
                        <?php echo number_format($unban_cost, 2); ?> TL ile Yasağı Kaldır
                    </button>
                </form>
            <?php else: ?>
                <button class="mt-4 w-full bg-gray-600 text-gray-400 font-bold py-2 px-4 rounded cursor-not-allowed">Yetersiz Bakiye</button>
            <?php endif; ?>
        </div>
        <a href="https://t.me/+nIaJD_Dv9AcxZWIx" target="_blank" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors">
            İtiraz Et (Telegram)
        </a>
        <a href="logout.php" class="mt-8 text-gray-400 hover:text-white">Çıkış Yap</a>
    </div>
</body>
</html>