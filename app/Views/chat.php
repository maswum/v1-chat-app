<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chattr - Chat Room</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    :root {
        --ink: #1a1a1a;
        --ink-muted: #666;
        --ink-faint: #999;
        --surface: #ffffff;
        --surface-2: #f6f5f2;
        --surface-3: #eeecea;
        --accent: #2a5cff;
        --accent-soft: #e8edff;
        --accent-dark: #1a3fcc;
        --green: #1d9e75;
        --green-soft: #e1f5ee;
        --border: rgba(0, 0, 0, 0.08);
        --radius: 14px;
        --radius-sm: 8px;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--surface-2);
        color: var(--ink);
        font-size: 16px;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
        height: 100vh;
        overflow: hidden;
    }

    .chat-container {
        display: flex;
        height: 100vh;
    }

    .sidebar {
        width: 320px;
        background: var(--surface);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
    }

    .sidebar-header h2 {
        font-family: 'DM Serif Display', serif;
        font-size: 1.4rem;
        color: var(--ink);
        margin-bottom: 0.5rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9rem;
        color: var(--ink-muted);
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--accent-soft);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        font-size: 0.8rem;
    }

    .online-users {
        flex: 1;
        overflow-y: auto;
    }

    .users-section {
        padding: 1rem 0;
    }

    .section-title {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--ink-faint);
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 0 1.5rem;
        margin-bottom: 0.5rem;
    }

    .user-list {
        list-style: none;
    }

    .user-item {
        padding: 0.75rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        transition: background 0.15s;
        border-bottom: 1px solid var(--border);
    }

    .user-item:hover,
    .user-item.active {
        background: var(--surface-2);
    }

    .user-item .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--green-soft);
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .user-details {
        flex: 1;
        min-width: 0;
    }

    .user-name {
        font-weight: 500;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-status {
        font-size: 0.8rem;
        color: var(--green);
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .user-status::before {
        content: '●';
        font-size: 0.6rem;
    }

    .chat-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: var(--surface);
    }

    .chat-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .chat-user-info .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--accent-soft);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .chat-user-details h3 {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .chat-user-details .status {
        font-size: 0.8rem;
        color: var(--ink-muted);
    }

    .chat-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn {
        padding: 0.5rem 1rem;
        border: none;
        border-radius: var(--radius-sm);
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .btn-outline {
        background: transparent;
        color: var(--ink);
        border: 1px solid var(--border);
    }

    .btn-outline:hover {
        background: var(--surface-2);
    }

    .messages-container {
        flex: 1;
        overflow-y: auto;
        padding: 1rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .message {
        display: flex;
        margin-bottom: 0.5rem;
    }

    .message.own {
        justify-content: flex-end;
    }

    .message.new {
        animation: messageSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .message.new.own {
        animation: messageSlideInRight 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .message.new .message-content {
        animation: messagePulse 0.5s ease-out 0.1s, messageBounce 0.6s ease-out;
    }

    .message-content {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: var(--radius);
        font-size: 0.9rem;
        line-height: 1.4;
        word-wrap: break-word;
        transition: box-shadow 0.3s ease;
    }

    .message:not(.own) .message-content {
        background: var(--surface-2);
        color: var(--ink);
        border-bottom-left-radius: 4px;
    }

    .message.own .message-content {
        background: var(--accent);
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    .message.new .message-content {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .message-time {
        font-size: 0.7rem;
        color: var(--ink-faint);
        margin-top: 0.25rem;
        text-align: right;
    }

    .message:not(.own) .message-time {
        text-align: left;
    }

    .message-input-area {
        border-top: 1px solid var(--border);
        padding: 1rem 1.5rem;
        background: var(--surface);
        display: flex;
        gap: 0.75rem;
        align-items: flex-end;
    }

    .message-input {
        flex: 1;
        min-height: 44px;
        max-height: 120px;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        resize: none;
        outline: none;
        transition: border-color 0.15s;
    }

    .message-input:focus {
        border-color: var(--accent);
    }

    .send-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--accent);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s;
    }

    .send-btn:hover {
        background: var(--accent-dark);
    }

    .send-btn svg {
        width: 18px;
        height: 18px;
        fill: white;
    }

    .empty-state {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        color: var(--ink-muted);
    }

    .empty-state h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        color: var(--ink);
    }

    .empty-state p {
        font-size: 0.9rem;
        max-width: 300px;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes messageSlideIn {
        0% {
            opacity: 0;
            transform: translateX(-30px) scale(0.95);
        }

        60% {
            opacity: 1;
        }

        100% {
            transform: translateX(0) scale(1);
        }
    }

    @keyframes messageSlideInRight {
        0% {
            opacity: 0;
            transform: translateX(30px) scale(0.95);
        }

        60% {
            opacity: 1;
        }

        100% {
            transform: translateX(0) scale(1);
        }
    }

    @keyframes messagePulse {
        0% {
            box-shadow: 0 0 0 0 rgba(42, 92, 255, 0.3);
        }

        50% {
            box-shadow: 0 0 0 8px rgba(42, 92, 255, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(42, 92, 255, 0);
        }
    }

    @keyframes messageBounce {
        0% {
            transform: scale(0.95) translateY(5px);
        }

        50% {
            transform: scale(1.02) translateY(-2px);
        }

        100% {
            transform: scale(1) translateY(0);
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 280px;
        }

        .chat-container {
            position: relative;
        }

        .sidebar {
            position: absolute;
            left: -280px;
            top: 0;
            height: 100%;
            z-index: 100;
            transition: left 0.3s;
        }

        .sidebar.open {
            left: 0;
        }

        .chat-area {
            width: 100%;
        }
    }
    </style>
</head>

<body>
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2>Chattr</h2>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= substr($currentUser['uuid'], 0, 2) ?>
                    </div>
                    <div>
                        <div>You (<?= substr($currentUser['uuid'], 0, 8) ?>...)</div>
                        <div style="font-size: 0.8rem; color: var(--green);">● Online</div>
                    </div>
                </div>
            </div>

            <div class="online-users">
                <div class="users-section">
                    <div class="section-title">Online Users</div>
                    <ul class="user-list" id="onlineUsersList">
                        <?php foreach ($onlineUsers as $user): ?>
                        <li class="user-item" data-uuid="<?= $user['uuid'] ?>">
                            <div class="avatar">
                                <?= substr($user['uuid'], 0, 2) ?>
                            </div>
                            <div class="user-details">
                                <div class="user-name">User <?= substr($user['uuid'], 0, 8) ?>...</div>
                                <div class="user-status">Online</div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php if (!empty($conversationUsers)): ?>
                <div class="users-section">
                    <div class="section-title">Recent Chats</div>
                    <ul class="user-list" id="recentChatsList">
                        <?php foreach ($conversationUsers as $user): ?>
                        <li class="user-item" data-uuid="<?= $user['uuid'] ?>">
                            <div class="avatar">
                                <?= substr($user['uuid'], 0, 2) ?>
                            </div>
                            <div class="user-details">
                                <div class="user-name">User <?= substr($user['uuid'], 0, 8) ?>...</div>
                                <div class="user-status">Recent</div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="chat-area">
            <div class="chat-header">
                <div class="chat-user-info" id="chatHeader">
                    <div class="empty-state">
                        <h3>Select a user to start chatting</h3>
                        <p>Choose someone from the sidebar to begin a conversation.</p>
                    </div>
                </div>
                <div class="chat-actions">
                    <a href="/logout" class="btn btn-outline">Logout</a>
                </div>
            </div>

            <div class="messages-container" id="messagesContainer">
                <div class="empty-state" id="emptyChatState">
                    <h3>Welcome to Chattr!</h3>
                    <p>Select a user from the sidebar to start chatting.</p>
                </div>
            </div>

            <div class="message-input-area" id="messageInputArea" style="display: none;">
                <textarea class="message-input" id="messageInput" placeholder="Type a message..." rows="1"></textarea>
                <button class="send-btn" id="sendButton">
                    <svg viewBox="0 0 24 24">
                        <path d="M2 21l21-9L2 3v7l15 2-15 2v7z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <script>
    let currentChatUser = null;
    let pollInterval = null;
    let lastMessageCount = 0;
    let messageTimestamps = new Set();

    // DOM elements
    const onlineUsersList = document.getElementById('onlineUsersList');
    const messagesContainer = document.getElementById('messagesContainer');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const messageInputArea = document.getElementById('messageInputArea');
    const emptyChatState = document.getElementById('emptyChatState');
    const chatHeader = document.getElementById('chatHeader');

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        setupEventListeners();
        startPolling();
    });

    function setupEventListeners() {
        // User selection - attach to existing items
        document.querySelectorAll('.user-item').forEach(item => {
            item.addEventListener('click', function() {
                const userUuid = this.getAttribute('data-uuid');
                selectUser(userUuid);
            });
        });

        // Also use event delegation for dynamically added items
        document.addEventListener('click', function(e) {
            const userItem = e.target.closest('.user-item');
            if (userItem) {
                const userUuid = userItem.getAttribute('data-uuid');
                if (userUuid) {
                    selectUser(userUuid);
                }
            }
        });

        // Send message
        sendButton.addEventListener('click', sendMessage);
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        // Auto-resize textarea
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
    }

    function selectUser(userUuid) {
        currentChatUser = userUuid;
        lastMessageCount = 0;
        messageTimestamps.clear();

        // Update UI
        document.querySelectorAll('.user-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-uuid="${userUuid}"]`).classList.add('active');

        // Show chat interface
        emptyChatState.style.display = 'none';
        messageInputArea.style.display = 'flex';

        // Update header
        const userItem = document.querySelector(`[data-uuid="${userUuid}"]`);
        const userName = userItem.querySelector('.user-name').textContent;
        const userAvatar = userItem.querySelector('.avatar').textContent;

        chatHeader.innerHTML = `
            <div class="chat-user-info">
                <div class="avatar">${userAvatar}</div>
                <div class="chat-user-details">
                    <h3>${userName}</h3>
                    <div class="status">● Online</div>
                </div>
            </div>
        `;

        // Load messages
        loadMessages();
    }

    function loadMessages() {
        if (!currentChatUser) return;

        fetch(`/chat/messages?with=${currentChatUser}`, {
                credentials: 'include'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    console.error('Error loading messages:', data.error);
                    alert('Error loading messages: ' + data.error);
                    return;
                }
                displayMessages(data.messages || []);
            })
            .catch(error => {
                console.error('Error loading messages:', error);
                alert('Error loading messages: ' + error.message);
            });
    }

    function displayMessages(messages) {
        messagesContainer.innerHTML = '';

        if (messages.length === 0) {
            messagesContainer.innerHTML = `
                <div class="empty-state">
                    <h3>No messages yet</h3>
                    <p>Start the conversation by sending a message.</p>
                </div>
            `;
            lastMessageCount = 0;
            messageTimestamps.clear();
            return;
        }

        const isNewMessages = messages.length > lastMessageCount;
        const newMessageIndices = new Set();

        // Identify new messages
        if (isNewMessages) {
            messages.forEach((msg, index) => {
                if (!messageTimestamps.has(msg.created_at)) {
                    newMessageIndices.add(index);
                }
            });
        }

        // Update tracking
        lastMessageCount = messages.length;
        messageTimestamps.clear();
        messages.forEach(msg => messageTimestamps.add(msg.created_at));

        // Create and add message elements
        messages.forEach((message, index) => {
            const messageElement = createMessageElement(message);

            // Add 'new' class only to new messages
            if (newMessageIndices.has(index)) {
                messageElement.classList.add('new');
            }

            messagesContainer.appendChild(messageElement);
        });

        // Scroll to bottom smoothly
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 50);
    }

    function createMessageElement(message) {
        const currentUserUuid = '<?= $currentUser['uuid'] ?>';
        const isOwn = message.sender_uuid === currentUserUuid;

        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isOwn ? 'own' : ''}`;

        const time = new Date(message.created_at).toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });

        messageDiv.innerHTML = `
            <div class="message-content">
                ${escapeHtml(message.message)}
                <div class="message-time">${time}</div>
            </div>
        `;

        return messageDiv;
    }

    function sendMessage() {
        const message = messageInput.value.trim();
        if (!message || !currentChatUser) {
            return;
        }

        fetch('/chat/send-message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'include',
                body: `receiver_uuid=${encodeURIComponent(currentChatUser)}&message=${encodeURIComponent(message)}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    loadMessages();
                } else {
                    alert('Failed to send message: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error sending message:', error);
                alert('Failed to send message: ' + error.message);
            });
    }

    function startPolling() {
        // Poll for online users every 30 seconds
        setInterval(() => {
            fetch('/chat/online-users', {
                    credentials: 'include'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('HTTP error! status: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.error) {
                        updateOnlineUsers(data.users);
                    }
                })
                .catch(error => console.error('Error polling users:', error));
        }, 30000);

        // Poll for new messages every 5 seconds if chatting
        pollInterval = setInterval(() => {
            if (currentChatUser) {
                loadMessages();
            }
        }, 5000);
    }

    function updateOnlineUsers(users) {
        const currentUsers = Array.from(onlineUsersList.children).map(li => li.dataset.uuid);

        // Remove users who went offline
        currentUsers.forEach(uuid => {
            if (!users.find(u => u.uuid === uuid)) {
                const userItem = onlineUsersList.querySelector(`[data-uuid="${uuid}"]`);
                if (userItem) userItem.remove();
            }
        });

        // Add new online users
        users.forEach(user => {
            if (!currentUsers.includes(user.uuid)) {
                const userItem = document.createElement('li');
                userItem.className = 'user-item';
                userItem.dataset.uuid = user.uuid;
                userItem.innerHTML = `
                    <div class="avatar">${user.uuid.substring(0, 2)}</div>
                    <div class="user-details">
                        <div class="user-name">User ${user.uuid.substring(0, 8)}...</div>
                        <div class="user-status">Online</div>
                    </div>
                `;
                onlineUsersList.appendChild(userItem);

                // Attach click listener to the new user item
                userItem.addEventListener('click', function() {
                    const userUuid = this.getAttribute('data-uuid');
                    selectUser(userUuid);
                });
            }
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Update online status when page unloads
    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('/chat/update-status', new URLSearchParams({
            'is_online': '0'
        }));
    });
    </script>
</body>

</html>