<?php
// Bu fonksiyon, çağrıldığı her sayfada modern ve efektli sidebar'ı oluşturur.
function render_sidebar($conn, $active_page = '') {
    if (!isset($_SESSION['user_id'])) return;

    $stmt = $conn->prepare("SELECT u.username, u.profile_picture, u.balance, u.status_message, r.badge_html FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = :user_id");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Arkadaşlık isteği sayısını çek
    $req_stmt = $conn->prepare("SELECT COUNT(*) FROM friends WHERE user_two_id = ? AND status = 'pending'");
    $req_stmt->execute([$_SESSION['user_id']]);
    $friend_request_count = $req_stmt->fetchColumn();

    $username = htmlspecialchars($user['username']);
    $badge = $user['badge_html'];
    $pfp = htmlspecialchars($user['profile_picture']);
    $balance = number_format($user['balance'], 2);
    $status_message = htmlspecialchars($user['status_message']);
    ?>
    <aside class="w-64 bg-gray-900/70 backdrop-blur-xl flex-shrink-0 h-full z-20 border-r border-gray-700/50">
        <div class="flex flex-col h-full">
            <div class="h-20 flex items-center justify-center border-b border-gray-700/50">
                <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500 tracking-wider">excode</h1>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-4">
                <div>
                    <span class="px-4 text-xs text-gray-500 font-semibold uppercase">Panel</span>
                    <div class="mt-2 space-y-2">
                        <a href="dashboard.php" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'dashboard') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>"><svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>Ana Sayfa</a>
                        <a href="chat.php" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'chat') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>"><svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"></path></svg>Sohbet</a>
                        <a href="friends.php" class="flex items-center justify-between px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'friends') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>">
                            <span class="flex items-center"><svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>Arkadaşlar</span>
                            <?php if ($friend_request_count > 0): ?>
                            <span class="w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center"><?php echo $friend_request_count; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="market.php" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'market') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>"><svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path></svg>Market</a>
                    </div>
                </div>
                <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] >= 3): ?>
                <div>
                    <span class="px-4 text-xs text-gray-500 font-semibold uppercase">Yönetim</span>
                     <div class="mt-2 space-y-2">
                        <a href="users.php" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'users') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>">Kullanıcılar</a>
                        <a href="admin.php" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'admin') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>">Aktivasyon Kodları</a>
                        <a href="post_announcement.php" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 <?php echo ($active_page == 'post_announcement') ? 'text-white bg-purple-600/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'; ?>">Duyuru Yap</a>
                    </div>
                </div>
                <?php endif; ?>
            </nav>
            <div class="px-3 py-3 mt-auto border-t border-gray-700/50 bg-gray-900/50">
                <div class="flex items-center">
                    <div class="relative">
                        <img src="uploads/<?php echo $pfp; ?>" alt="Profil" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-400 border-2 border-gray-800"></span>
                    </div>
                    <div class="ml-3 overflow-hidden">
                        <div class="flex items-center gap-x-1"><p class="text-sm font-semibold text-white truncate"><?php echo $username; ?></p><?php echo $badge; ?></div>
                        <p class="text-xs text-gray-400 truncate"><?php echo $status_message; ?></p>
                    </div>
                    <div class="ml-auto flex items-center space-x-2">
                         <a href="settings.php" title="Ayarlar" class="p-1 text-gray-400 hover:text-white rounded-md hover:bg-gray-700/50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                         </a>
                         <a href="logout.php" title="Çıkış Yap" class="p-1 text-gray-400 hover:text-red-500 rounded-md hover:bg-gray-700/50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                         </a>
                    </div>
                </div>
            </div>
        </div>
    </aside>
    <?php
}
?>