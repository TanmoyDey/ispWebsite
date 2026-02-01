<?php
require_once 'config.php';
header('Content-Type: text/plain');

echo "=== DATABASE DEBUG ===\n";

// 1. Check Admins Table Schema
echo "\n[Admins Table Schema]\n";
try {
    $stmt = $pdo->query("DESCRIBE admins");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    print_r($columns);
    if (in_array('last_active', $columns)) {
        echo "SUCCESS: 'last_active' column exists.\n";
    } else {
        echo "FAILURE: 'last_active' column MISSING!\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// 2. Check Admin Activity
echo "\n[Admin Activity]\n";
try {
    $stmt = $pdo->query("SELECT id, name, last_active FROM admins");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($admins);
    
    // Test the Online Logic manually
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins WHERE last_active > (NOW() - INTERVAL 2 MINUTE)");
    $count = $stmt->fetchColumn();
    echo "Active Admins (Last 2 mins): $count\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// 3. Check Chat Sessions
echo "\n[Chat Sessions]\n";
try {
    $stmt = $pdo->query("SELECT * FROM chat_sessions ORDER BY id DESC LIMIT 5");
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($sessions);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// 4. Check Chat Messages
echo "\n[Chat Messages]\n";
try {
    $stmt = $pdo->query("SELECT * FROM chat_messages ORDER BY id DESC LIMIT 5");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($messages);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
