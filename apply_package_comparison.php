<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_package_comparison.sql');
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }
    
    echo "✅ Package comparison table created and demo content added!<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<br><a href='admin/package_comparison.php'>Go to Package Comparison Manager</a>";
?>
