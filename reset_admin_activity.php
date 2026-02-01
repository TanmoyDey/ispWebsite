<?php
require_once 'config.php';

// Reset all admin last_active timestamps to NULL
$stmt = $pdo->query("UPDATE admins SET last_active = NULL");

echo "Admin activity reset successfully!\n";
echo "All admin last_active timestamps have been cleared.\n";
echo "The online status will now only show when an admin actively clicks on a chat.\n";
?>
