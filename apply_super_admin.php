<?php
require_once 'config.php';

try {
    // Add super admin column
    $pdo->exec("ALTER TABLE admins ADD COLUMN is_super_admin TINYINT(1) DEFAULT 0");
    echo "✅ Added is_super_admin column<br>";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "✓ Column already exists<br>";
    } else {
        echo "Error: " . $e->getMessage() . "<br>";
    }
}

try {
    // Mark admin id=1 as super admin
    $pdo->exec("UPDATE admins SET is_super_admin = 1 WHERE id = 1");
    echo "✅ Marked admin ID 1 as Super Admin<br>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

echo "<br><a href='admin/users.php'>Go to User Manager</a>";
?>
