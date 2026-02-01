<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_rbac.sql');
    
    // Execute multiple statements
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    echo "RBAC Database updated successfully.\n";
    
    // Check columns
    $stmt = $pdo->query("DESCRIBE admins");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Columns in admins table: " . implode(", ", $columns) . "\n";

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
