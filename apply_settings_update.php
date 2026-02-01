<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_settings_update.sql');
    $pdo->exec($sql);
    echo "Database settings updated successfully.";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
