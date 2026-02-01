<?php
require_once 'config.php';
header('Content-Type: text/plain');

echo "=== DATABASE DEBUG V2 ===\n";

// 1. Check Admin Activity
echo "\n[Admin Activity Check]\n";
try {
    // Fetch schema again to be sure of column names
    $stmt = $pdo->query("DESCRIBE admins");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $nameField = in_array('username', $cols) ? 'username' : 'email';
    
    $stmt = $pdo->query("SELECT id, $nameField, last_active FROM admins");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($admins);
    
    // Test Query for Online Status
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins WHERE last_active > (NOW() - INTERVAL 2 MINUTE)");
    $count = $stmt->fetchColumn();
    echo "Active Admins Logic Check (Last 2 mins): $count\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// 2. Fetch Active Sessions Query Test
echo "\n[Active Sessions Logic Check]\n";
try {
    $sql = "SELECT s.*, 
            (SELECT COUNT(*) FROM chat_messages m WHERE m.session_id = s.id AND m.sender_type = 'guest' AND m.is_read = 0) as unread_count,
            (SELECT message FROM chat_messages m WHERE m.session_id = s.id ORDER BY id DESC LIMIT 1) as last_message
            FROM chat_sessions s 
            WHERE s.status = 'active'
            ORDER BY s.last_activity DESC";
    
    $stmt = $pdo->query($sql);
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($sessions) . " active sessions.\n";
    print_r($sessions);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// 3. Test Session Start Safety
echo "\n[Session Status]\n";
echo "Session Status: " . session_status() . " (2 confirmed active)\n";
if (isset($_SESSION['admin_id'])) {
    echo "Admin ID in Session: " . $_SESSION['admin_id'] . "\n";
} else {
    echo "No Admin ID in Session (Expected if run from CLI)\n";
}
?>
