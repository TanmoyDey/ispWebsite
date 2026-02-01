<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="flex flex-col h-[calc(100vh-80px)] overflow-hidden">
    <!-- Top Bar -->
    <div class="px-6 py-3 border-b border-gray-200 bg-white flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Live Support</h1>
        <div id="status-indicator" class="flex items-center gap-2 text-sm text-green-600 font-medium">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Online
        </div>
    </div>

    <div class="flex-1 flex overflow-hidden">
        <!-- Sessions List (Left Sidebar) -->
        <div class="w-64 bg-white border-r border-gray-200 flex flex-col">
            <div class="p-4 border-b border-gray-100">
                <input type="text" id="chat-search" placeholder="Search chats..." class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 bg-gray-50">
            </div>
            <div id="sessions-list" class="flex-1 overflow-y-auto">
                <!-- Sessions will be loaded here -->
                <div class="p-4 text-center text-gray-400 text-sm">Loading...</div>
            </div>
        </div>

        <!-- Chat Area (Right Panel) -->
        <div class="flex-1 flex flex-col bg-gray-50 relative">
            <!-- No Chat Selected State -->
            <div id="no-chat-selected" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <p>Select a conversation to start chatting</p>
            </div>

            <!-- Chat Header -->
            <div id="chat-header" class="hidden px-6 py-3 bg-white border-b border-gray-200 flex justify-between items-center z-10">
                <div>
                    <h2 id="current-chat-name" class="font-bold text-gray-800">User Name</h2>
                    <p id="current-chat-status" class="text-xs text-green-500">Active now</p>
                </div>
            </div>

            <!-- Messages -->
            <div id="messages-area" class="hidden flex-1 p-4 overflow-y-auto space-y-3">
                <!-- Messages go here -->
            </div>

            <!-- Input -->
            <div id="chat-input-area" class="hidden p-3 bg-white border-t border-gray-200">
                <form onsubmit="event.preventDefault(); sendAdminMessage();" class="flex gap-4">
                    <input type="text" id="admin-message-input" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Type your reply...">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">Send</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let currentSessionId = null;
let lastMessageId = 0;
let sessionsPollInterval = null;
let messagesPollInterval = null;

document.addEventListener('DOMContentLoaded', () => {
    startSessionsPolling();
    startHeartbeat();
    
    // Setup search functionality
    const searchInput = document.getElementById('chat-search');
    if (searchInput) {
        searchInput.addEventListener('input', filterSessions);
    }
});

function startHeartbeat() {
    // Only update status when actively chatting
    setInterval(updateStatus, 30000); // Every 30 seconds for faster response
}

function updateStatus() {
    // Only mark as online if admin has selected a chat session
    if (currentSessionId) {
        fetch('../api/chat_api.php?action=update_admin_status');
    }
}

function startSessionsPolling() {
    fetchSessions();
    sessionsPollInterval = setInterval(fetchSessions, 3000);
}

function fetchSessions() {
    fetch('../api/chat_api.php?action=fetch_active_sessions')
    .then(res => res.json())
    .then(sessions => {
        const list = document.getElementById('sessions-list');
        list.innerHTML = '';
        if (sessions.length === 0) {
            list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">No active chats</div>';
            return;
        }

        sessions.forEach(session => {
            const isActive = currentSessionId == session.id;
            const item = document.createElement('div');
            item.className = `p-4 border-b border-gray-50 cursor-pointer hover:bg-gray-50 transition ${isActive ? 'bg-blue-50 border-l-4 border-blue-600' : ''}`;
            item.onclick = () => selectSession(session.id, session.guest_name);
            item.setAttribute('data-name', session.guest_name.toLowerCase());
            
            item.innerHTML = `
                <div class="flex justify-between items-start mb-1">
                    <h3 class="font-semibold text-gray-800">${session.guest_name}</h3>
                    ${session.unread_count > 0 ? `<span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">${session.unread_count}</span>` : ''}
                </div>
                <p class="text-xs text-gray-500 truncate">${session.last_message || 'No messages yet'}</p>
                <div class="mt-2 flex items-center gap-1 text-xs text-gray-400">
                    <span class="w-1.5 h-1.5 rounded-full ${session.status === 'active' ? 'bg-green-500' : 'bg-gray-300'}"></span>
                    ${new Date(session.last_activity).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                </div>
            `;
            list.appendChild(item);
        });
    });
}

function filterSessions() {
    const searchValue = document.getElementById('chat-search').value.toLowerCase();
    const items = document.querySelectorAll('#sessions-list > div[data-name]');
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(searchValue)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

function selectSession(sessionId, name) {
    currentSessionId = sessionId;
    lastMessageId = 0;
    
    // UI Updates
    document.getElementById('no-chat-selected').classList.add('hidden');
    document.getElementById('chat-header').classList.remove('hidden');
    document.getElementById('messages-area').classList.remove('hidden');
    document.getElementById('chat-input-area').classList.remove('hidden');
    
    document.getElementById('current-chat-name').innerText = name;
    document.getElementById('messages-area').innerHTML = ''; // Clear prev messages

    // Mark as read
    fetch('../api/chat_api.php?action=mark_read', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ session_id: sessionId })
    });

    // Start Polling Messages
    if (messagesPollInterval) clearInterval(messagesPollInterval);
    fetchMessages();
    messagesPollInterval = setInterval(fetchMessages, 2000);
    
    // Refresh sessions list immediately to clear unread badge
    fetchSessions();
    
    // Immediately mark admin as online when chat is selected
    updateStatus();
    
    // Also update status when admin focuses on input (for instant feedback)
    setTimeout(() => {
        const input = document.getElementById('admin-message-input');
        if (input) {
            input.addEventListener('focus', updateStatus, { once: true });
        }
    }, 100);
}

function fetchMessages() {
    if (!currentSessionId) return;

    fetch(`../api/chat_api.php?action=fetch_messages&session_id=${currentSessionId}&last_id=${lastMessageId}`)
    .then(res => res.json())
    .then(messages => {
        if (messages.length > 0) {
            messages.forEach(msg => {
                appendMessage(msg.message, msg.sender_type);
                if (msg.id > lastMessageId) lastMessageId = msg.id;
            });
            scrollToBottom();
        }
    });
}

function sendAdminMessage() {
    const input = document.getElementById('admin-message-input');
    const message = input.value.trim();
    if (!message || !currentSessionId) return;

    // Optimistic
    appendMessage(message, 'admin');
    scrollToBottom();
    input.value = '';

    fetch('../api/chat_api.php?action=send_message', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            session_id: currentSessionId,
            sender_type: 'admin',
            message: message
        })
    });
}

function appendMessage(text, sender) {
    const container = document.getElementById('messages-area');
    const div = document.createElement('div');
    div.className = sender === 'admin' ? 'flex justify-end' : 'flex justify-start';
    
    const bubble = document.createElement('div');
    bubble.className = sender === 'admin' 
        ? 'bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl px-5 py-3 max-w-lg shadow-sm'
        : 'bg-white text-gray-800 border border-gray-200 rounded-r-2xl rounded-tl-2xl px-5 py-3 max-w-lg shadow-sm';
    bubble.textContent = text;
    
    div.appendChild(bubble);
    container.appendChild(div);
}

function scrollToBottom() {
    const container = document.getElementById('messages-area');
    container.scrollTop = container.scrollHeight;
}
</script>

<?php require_once 'includes/footer.php'; ?>
