<?php
require_once 'config.php';

try {
    $pdo->exec("ALTER TABLE messages ADD COLUMN is_read TINYINT(1) DEFAULT 0");
    echo "✅ Added is_read column to messages table<br>";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "✓ Column already exists<br>";
    } else {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
}

echo "<br><a href='admin/messages.php'>Go to Messages</a>";
?>
