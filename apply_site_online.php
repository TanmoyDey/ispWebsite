<?php
require_once 'config.php';

try {
    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'site_online'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>Column site_online already exists. No change needed.</p>";
    } else {
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN site_online TINYINT(1) NOT NULL DEFAULT 1");
        echo "<p style='color: green;'>✅ site_online column added. Website toggle is ready.</p>";
    }
    echo "<p><a href='admin/dashboard.php'>Go to Dashboard</a> | <a href='admin/settings.php'>Site Settings</a></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
