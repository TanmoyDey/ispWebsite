<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// লগইন ছাড়া এক্সেস বন্ধ
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

echo "<h1>Debug Info</h1>";
echo "Session Role: " . ($_SESSION['role'] ?? 'NOT SET') . "<br>";
echo "Admin ID: " . ($_SESSION['admin_id'] ?? 'NOT SET') . "<br>";

if (isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $user = $stmt->fetch();
    echo "DB Role: " . ($user['role'] ?? 'NOT FOUND') . "<br>";
    
    // Force Update if needed
    if (($user['role'] ?? '') !== 'system_engineer') {
        echo "Updating role to system_engineer...<br>";
        $stmt = $pdo->prepare("UPDATE admins SET role = 'system_engineer' WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        echo "Updated! Refresh this page to see change.";
    }
} else {
    echo "Not logged in.";
}
?>
