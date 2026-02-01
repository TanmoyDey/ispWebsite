<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_add_package_category.sql');
    $pdo->exec($sql);
    echo "Database updated successfully! Added 'category' column to 'packages' table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column 'category' already exists. Skipping.";
    } else {
        echo "Error updating database: " . $e->getMessage();
    }
}
?>
