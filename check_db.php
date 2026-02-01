<?php
require_once 'config.php';

try {
    $stmt = $pdo->query("DESCRIBE site_settings");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Columns in site_settings:\n";
    foreach ($columns as $col) {
        echo "- $col\n";
    }

    echo "\n";
    
    $stmt = $pdo->query("DESCRIBE menu_items");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Columns in menu_items:\n";
    foreach ($columns as $col) {
        echo "- $col\n";
    }

    echo "\n";

    $stmt = $pdo->query("DESCRIBE pages");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Columns in pages:\n";
    foreach ($columns as $col) {
        echo "- $col\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
