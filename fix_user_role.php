<?php
require_once 'config.php';

// Force update admin user to system_engineer
$pdo->exec("UPDATE admins SET role='system_engineer' WHERE id=1");

echo "User role updated to System Engineer!<br>";
echo "You can now access User Manager and Role Settings.<br>";
echo "<a href='admin/dashboard.php'>Go to Dashboard</a>";
?>
