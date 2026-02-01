<?php
require_once 'config.php';

try {
    // Add profile fields
    $pdo->exec("
        ALTER TABLE admins 
        ADD COLUMN IF NOT EXISTS email VARCHAR(255) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS full_name VARCHAR(255) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS phone VARCHAR(20) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS profile_picture VARCHAR(255) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS bio TEXT DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS last_login DATETIME DEFAULT NULL
    ");
    echo "✅ Profile fields added successfully!<br>";
} catch (Exception $e) {
    // If using older MySQL version, add columns one by one
    $columns = [
        'email' => 'VARCHAR(255) DEFAULT NULL',
        'full_name' => 'VARCHAR(255) DEFAULT NULL',
        'phone' => 'VARCHAR(20) DEFAULT NULL',
        'profile_picture' => 'VARCHAR(255) DEFAULT NULL',
        'bio' => 'TEXT DEFAULT NULL',
        'last_login' => 'DATETIME DEFAULT NULL'
    ];
    
    foreach ($columns as $col => $type) {
        try {
            $pdo->exec("ALTER TABLE admins ADD COLUMN $col $type");
            echo "✅ Added column: $col<br>";
        } catch (Exception $e2) {
            if (strpos($e2->getMessage(), 'Duplicate column') !== false) {
                echo "✓ Column $col already exists<br>";
            } else {
                echo "❌ Error adding $col: " . $e2->getMessage() . "<br>";
            }
        }
    }
}

echo "<br><a href='admin/profile.php'>Go to My Profile</a>";
?>
