<?php
header('Content-Type: application/json');
require_once '../config.php';

// Action dispatcher
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'start_session':
        start_session();
        break;
    case 'send_message':
        send_message();
        break;
    case 'fetch_messages':
        fetch_messages();
        break;
    case 'fetch_active_sessions':
        fetch_active_sessions();
        break;
    case 'mark_read':
        mark_read();
        break;
    case 'update_admin_status':
        update_admin_status();
        break;
    case 'get_agent_status':
        get_agent_status();
        break;
    case 'get_unread_count':
        get_unread_count();
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

function update_admin_status() {
    global $pdo;
    // Session is already started by config.php
    if (isset($_SESSION['admin_id'])) {
        $stmt = $pdo->prepare("UPDATE admins SET last_active = NOW() WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        echo json_encode(['status' => 'updated']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    }
}

function get_agent_status() {
    global $pdo;
    // Check if any admin active in last 2 minutes
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins WHERE last_active > (NOW() - INTERVAL 2 MINUTE)");
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        echo json_encode(['status' => 'online', 'message' => 'We are Online']);
    } else {
        echo json_encode(['status' => 'offline', 'message' => 'Leave a message']);
    }
}

function get_unread_count() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM chat_messages WHERE sender_type='guest' AND is_read=0");
    $count = $stmt->fetchColumn();
    echo json_encode(['count' => (int)$count]);
}

function start_session() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    $name = htmlspecialchars($data['name'] ?? 'Guest');
    $phone = htmlspecialchars($data['phone'] ?? '');
    $guest_id = $data['guest_id'] ?? uniqid('guest_', true);
    $initial_message = htmlspecialchars($data['initial_message'] ?? '');

    // Check if session exists for this guest_id
    $stmt = $pdo->prepare("SELECT id FROM chat_sessions WHERE guest_id = ? AND status = 'active'");
    $stmt->execute([$guest_id]);
    $session = $stmt->fetch();

    if ($session) {
        // Update last activity
        $update = $pdo->prepare("UPDATE chat_sessions SET last_activity = NOW() WHERE id = ?");
        $update->execute([$session['id']]);
        $session_id = $session['id'];
        $status = 'resumed';
    } else {
        // Create new session
        $stmt = $pdo->prepare("INSERT INTO chat_sessions (guest_name, guest_phone, guest_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $phone, $guest_id]);
        $session_id = $pdo->lastInsertId();
        $status = 'new';
    }

    // Send initial message if provided and new session/or simple append
    if (!empty($initial_message) && $status === 'new') {
        $stmt = $pdo->prepare("INSERT INTO chat_messages (session_id, sender_type, message) VALUES (?, ?, ?)");
        $stmt->execute([$session_id, 'guest', $initial_message]);
    }

    echo json_encode(['session_id' => $session_id, 'guest_id' => $guest_id, 'status' => $status]);
}

function send_message() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    $session_id = (int)($data['session_id'] ?? 0);
    $sender_type = ($data['sender_type'] ?? 'guest') === 'admin' ? 'admin' : 'guest';
    $message = htmlspecialchars($data['message'] ?? '', ENT_QUOTES, 'UTF-8');

    if (empty(trim($data['message'] ?? ''))) {
        echo json_encode(['error' => 'Empty message']);
        return;
    }
    // Only allow sender_type 'admin' if user is actually logged in as admin
    if ($sender_type === 'admin' && !isset($_SESSION['admin_id'])) {
        $sender_type = 'guest';
    }

    $stmt = $pdo->prepare("INSERT INTO chat_messages (session_id, sender_type, message) VALUES (?, ?, ?)");
    $stmt->execute([$session_id, $sender_type, $message]);

    // Update last activity for session
    $update = $pdo->prepare("UPDATE chat_sessions SET last_activity = NOW() WHERE id = ?");
    $update->execute([$session_id]);

    echo json_encode(['status' => 'sent']);
}

function fetch_messages() {
    global $pdo;
    $session_id = $_GET['session_id'];
    $last_id = $_GET['last_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM chat_messages WHERE session_id = ? AND id > ? ORDER BY created_at ASC");
    $stmt->execute([$session_id, $last_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($messages);
}

function fetch_active_sessions() {
    global $pdo;
    
    // Fetch active sessions with unread count
    $sql = "SELECT s.*, 
            (SELECT COUNT(*) FROM chat_messages m WHERE m.session_id = s.id AND m.sender_type = 'guest' AND m.is_read = 0) as unread_count,
            (SELECT message FROM chat_messages m WHERE m.session_id = s.id ORDER BY id DESC LIMIT 1) as last_message
            FROM chat_sessions s 
            WHERE s.status = 'active' 
            ORDER BY s.last_activity DESC";
    
    $sessions = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($sessions);
}

function mark_read() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    $session_id = $data['session_id'];

    $stmt = $pdo->prepare("UPDATE chat_messages SET is_read = 1 WHERE session_id = ? AND sender_type = 'guest'");
    $stmt->execute([$session_id]);
    
    echo json_encode(['status' => 'marked_read']);
}
?>
