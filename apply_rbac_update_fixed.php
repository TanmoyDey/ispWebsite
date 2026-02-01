<?php
require_once 'config.php';

try {
    // Read SQL file
    $sql = file_get_contents('database_rbac.sql');
    
    // Split into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }
    
    echo "RBAC Database updated successfully.\n";
    
    // Check tables
    $tables = $pdo->query("SHOW TABLES LIKE 'role_permissions'")->fetchAll();
    if (count($tables) > 0) {
        echo "Table 'role_permissions' exists.\n";
    } else {
        echo "Table 'role_permissions' MISSING!\n";
    }

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
