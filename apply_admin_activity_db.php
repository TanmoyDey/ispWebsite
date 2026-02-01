<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_add_admin_activity.sql');
    $pdo->exec($sql);
    echo "Admin table updated successfully!";
} catch (PDOException $e) {
    // Column might already exist, safe to ignore or just print error
    echo "Note: " . $e->getMessage();
}
?>
