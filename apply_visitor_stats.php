<?php
require_once 'config.php';

try {
    $sql = file_get_contents('create_visitor_stats_table.sql');
    $pdo->exec($sql);
    echo "Visitor stats table created successfully!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
