<?php
require_once 'config.php';

echo "<h1>RBAC System Fix</h1>";
echo "<style>body{font-family:sans-serif;padding:20px;} .success{color:green;} .error{color:red;}</style>";

// Step 1: Check if role column exists
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM admins LIKE 'role'");
    if ($stmt->rowCount() == 0) {
        echo "<p class='error'>❌ 'role' column missing. Adding it...</p>";
        $pdo->exec("ALTER TABLE admins ADD COLUMN role ENUM('system_engineer', 'admin', 'manager') DEFAULT 'admin'");
        echo "<p class='success'>✅ Added 'role' column</p>";
    } else {
        echo "<p class='success'>✅ 'role' column exists</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>Error checking role column: " . $e->getMessage() . "</p>";
}

// Step 2: Check if role_permissions table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'role_permissions'");
    if ($stmt->rowCount() == 0) {
        echo "<p class='error'>❌ 'role_permissions' table missing. Creating it...</p>";
        $pdo->exec("
            CREATE TABLE role_permissions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                role ENUM('admin', 'manager') NOT NULL,
                section VARCHAR(50) NOT NULL,
                can_access TINYINT(1) DEFAULT 0,
                UNIQUE KEY unique_permission (role, section)
            )
        ");
        echo "<p class='success'>✅ Created 'role_permissions' table</p>";
        
        // Insert permissions
        $permissions = [
            ['admin', 'dashboard', 1], ['admin', 'hero', 1], ['admin', 'packages', 1],
            ['admin', 'services', 1], ['admin', 'features', 1], ['admin', 'coverage', 1],
            ['admin', 'pages', 1], ['admin', 'menu', 1], ['admin', 'messages', 1],
            ['admin', 'settings', 1], ['admin', 'users', 1], ['admin', 'roles', 1],
            ['manager', 'dashboard', 1], ['manager', 'hero', 1], ['manager', 'packages', 1],
            ['manager', 'services', 1], ['manager', 'features', 1], ['manager', 'coverage', 1],
            ['manager', 'pages', 1], ['manager', 'menu', 0], ['manager', 'messages', 1],
            ['manager', 'settings', 0], ['manager', 'users', 0], ['manager', 'roles', 0]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO role_permissions (role, section, can_access) VALUES (?, ?, ?)");
        foreach ($permissions as $perm) {
            $stmt->execute($perm);
        }
        echo "<p class='success'>✅ Inserted default permissions</p>";
    } else {
        echo "<p class='success'>✅ 'role_permissions' table exists</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>Error with role_permissions: " . $e->getMessage() . "</p>";
}

// Step 3: Update admin user to system_engineer
try {
    $pdo->exec("UPDATE admins SET role='system_engineer' WHERE id=1");
    echo "<p class='success'>✅ Updated your account to System Engineer</p>";
} catch (Exception $e) {
    echo "<p class='error'>Error updating user role: " . $e->getMessage() . "</p>";
}

// Step 4: Check current session
echo "<h2>Session Status</h2>";
echo "<p>Admin ID: " . ($_SESSION['admin_id'] ?? 'NOT SET') . "</p>";
echo "<p>Current Role in Session: " . ($_SESSION['role'] ?? 'NOT SET') . "</p>";

if (isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT role FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $db_role = $stmt->fetchColumn();
    echo "<p>Role in Database: " . ($db_role ?? 'NOT FOUND') . "</p>";
}

echo "<hr>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li><strong>LOGOUT</strong> from admin panel completely</li>";
echo "<li><strong>LOGIN</strong> again</li>";
echo "<li>Try accessing <strong>User Manager</strong> or <strong>Role Settings</strong></li>";
echo "</ol>";
echo "<br><a href='admin/logout.php' style='background:red;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>LOGOUT NOW</a>";
?>
