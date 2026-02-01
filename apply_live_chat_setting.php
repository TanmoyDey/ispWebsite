<?php
require_once 'config.php';
try {
    $col = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'live_chat_enabled'");
    if ($col->rowCount() === 0) {
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN live_chat_enabled TINYINT(1) NOT NULL DEFAULT 1");
        echo "live_chat_enabled column added to site_settings. Live chat is ON by default.";
    } else {
        echo "live_chat_enabled column already exists.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
