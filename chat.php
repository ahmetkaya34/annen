<?php
require 'check_auth.php';
require 'sidebar.php';

$friends = $conn->prepare("SELECT u.id, u.username, u.profile_picture FROM friends f JOIN users u ON u.id = IF(f.user_one_id = ?, f.user_two_id, f.user_one_id) WHERE (f.user_one_id = ? OR f.user_two_id = ?) AND f.status = 'accepted'");
$friends->execute([$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id']]);
$friend_list = $friends->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sohbet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* ... CSS stilleri burada ... */
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden bg-gray-900/70">
        <?php render_sidebar($conn, 'chat'); ?>
        <aside class="w-72 bg-gray-800/50 backdrop-blur-xl flex-shrink-0 h-full z-10 border-r border-gray-700/50">
            <div class="px-2 py-2 space-y-1">
                <a href="#" onclick="loadChat({id: 0, name: '# genel-sohbet', type: 'general'})" class="flex items-center px-2 py-2 text-sm font-medium text-white bg-gray-700/50 rounded-md"># genel-sohbet</a>
                <h3 class="px-2 pt-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Özel Mesajlar</h3>
                <div class="space-y-1">
                    <?php foreach($friend_list as $friend): ?>
                    <a href="#" onclick="loadChat({id: <?php echo $friend['id']; ?>, name: '<?php echo htmlspecialchars($friend['username']); ?>', type: 'private'})" class="flex items-center px-2 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700/50 rounded-md">
                        <img src="uploads/<?php echo htmlspecialchars($friend['profile_picture']); ?>" class="w-6 h-6 rounded-full mr-2">
                        <?php echo htmlspecialchars($friend['username']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
        <main class="flex-1 flex flex-col">
            <header class="flex-shrink-0 bg-gray-800/50 backdrop-blur-xl border-b border-gray-700/50 p-4 flex items-center justify-between">
                <h2 id="chat-header" class="text-xl font-semibold text-white"></h2>
                <div id="call-buttons" class="flex items-center space-x-3 hidden">
                    <button onclick="initiateCall()" class="text-gray-400 hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></button>
                </div>
            </header>
            <div id="chat-messages" class="flex-1 p-4 overflow-y-auto space-y-4"></div>
            <footer class="flex-shrink-0 p-4">
                <form id="message-form" class="bg-gray-700/80 rounded-lg flex items-center">
                    <input type="text" id="message-input" class="w-full bg-transparent p-3 text-white placeholder-gray-400 focus:outline-none" autocomplete="off">
                    <button type="submit" class="p-3 text-gray-400 hover:text-white"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg></button>
                </form>
            </footer>
        </main>
    </div>

    <script>
        let currentChat = { id: 0, name: '# genel-sohbet', type: 'general' };
        let lastMessageId = 0;
        let fetchInterval;

        const chatMessages = document.getElementById('chat-messages');
        const messageForm = document.getElementById('message-form');
        const messageInput = document.getElementById('message-input');
        const chatHeader = document.getElementById('chat-header');
        const callButtons = document.getElementById('call-buttons');

        async function loadChat(chatConfig) {
            clearInterval(fetchInterval);
            currentChat = chatConfig;
            lastMessageId = 0;
            
            chatHeader.textContent = currentChat.name;
            messageInput.placeholder = `${currentChat.name} kanalına mesaj gönder`;
            chatMessages.innerHTML = '<p class="text-center text-gray-400">Mesajlar yükleniyor...</p>';
            
            callButtons.classList.toggle('hidden', currentChat.type !== 'private');

            const response = await fetch(`chat_api.php?action=fetch_messages&chat_with_id=${currentChat.id}`);
            const result = await response.json();

            if (result.status === 'success') {
                chatMessages.innerHTML = '';
                result.messages.forEach(appendMessage);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            } else {
                chatMessages.innerHTML = `<p class="text-center text-red-400">${result.message}</p>`;
            }
            fetchInterval = setInterval(fetchNewMessages, 2500);
        }

        function appendMessage(msg) {
            // ... (mesajları HTML'e dönüştürme mantığı)
            const lastMsgEl = chatMessages.querySelector('[data-message-id]:last-child');
            if (lastMsgEl) lastMessageId = lastMsgEl.dataset.messageId;
        }

        async function fetchNewMessages() {
            const response = await fetch(`chat_api.php?action=fetch_messages&chat_with_id=${currentChat.id}&last_id=${lastMessageId}`);
            const result = await response.json();
            if (result.status === 'success' && result.messages.length > 0) {
                const isScrolledToBottom = chatMessages.scrollHeight - chatMessages.clientHeight <= chatMessages.scrollTop + 50;
                result.messages.forEach(appendMessage);
                if (isScrolledToBottom) chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }

        messageForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;
            messageInput.value = '';
            
            const formData = new FormData();
            formData.append('action', 'send_message');
            formData.append('receiver_id', currentChat.id);
            formData.append('message', message);
            
            await fetch('chat_api.php', { method: 'POST', body: formData });
            fetchNewMessages();
        });

        window.onload = () => loadChat({id: 0, name: '# genel-sohbet', type: 'general'});
    </script>
</body>
</html>