<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_package_order.sql');
    $pdo->exec($sql);
    echo "Database updated successfully: Added display_order to packages table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column already exists, skipping.";
    } else {
        echo "Error updating database: " . $e->getMessage();
    }
}
?>
