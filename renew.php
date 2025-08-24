<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abonelik Yenile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-effect { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md glass-effect rounded-2xl shadow-2xl p-8 space-y-6 text-center">
        <h1 class="text-3xl font-bold text-rose-400">Aboneliğiniz Sona Erdi!</h1>
        <p class="text-gray-300">Merhaba <?php echo $username; ?>, devam etmek için lütfen yeni bir aktivasyon kodu girin.</p>
        
        <div id="message-area" class="text-sm font-medium text-center p-3 rounded-lg hidden"></div>

        <form id="renew-form" class="space-y-4">
            <input type="text" id="activation-code" class="w-full p-3 bg-black/20 border border-transparent rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-rose-500" placeholder="Yeni Aktivasyon Kodu" required>
            <button type="submit" class="w-full p-3 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 rounded-lg font-semibold text-white transition-all duration-300 shadow-lg shadow-rose-500/30 transform hover:scale-105">Aboneliği Yenile</button>
        </form>
        <a href="logout.php" class="text-sm text-gray-400 hover:text-white transition">Çıkış Yap</a>
    </div>

    <script>
        document.getElementById('renew-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const messageArea = document.getElementById('message-area');
            const code = document.getElementById('activation-code').value;

            const response = await fetch('renew_process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ activation_code: code })
            });
            const result = await response.json();

            messageArea.textContent = result.message;
            messageArea.className = `text-sm font-medium text-center p-3 rounded-lg ${result.status === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'}`;
            messageArea.classList.remove('hidden');

            if (result.status === 'success') {
                setTimeout(() => window.location.href = 'dashboard.php', 1500);
            }
        });
    </script>
</body>
</html>
