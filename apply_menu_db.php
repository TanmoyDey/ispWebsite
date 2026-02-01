<?php
require_once 'config.php';

$sql = file_get_contents('database_menu_update.sql');

try {
    $pdo->exec($sql);
    echo "Database updated successfully.";
} catch (PDOException $e) {
    // If error is about column already exists, that's fine.
    echo "Error (might be expected if already run): " . $e->getMessage();
}
?>
