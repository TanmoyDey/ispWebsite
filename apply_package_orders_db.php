<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_add_package_orders.sql');
    $pdo->exec($sql);
    echo "Successfully created package_orders table!";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
