<?php
require_once 'config.php';

echo "<h2>Applying Client Portal Database Update...</h2>";

try {
    $sql = file_get_contents('database_client_portal_update.sql');
    
    // Execute the SQL
    $pdo->exec($sql);
    
    echo "<p style='color: green;'>✅ Client Portal tables created successfully!</p>";
    echo "<p style='color: green;'>✅ Default settings, features, and FAQs added!</p>";
    echo "<p><a href='admin/client_portal.php'>Go to Client Portal Settings</a> | <a href='cc.php'>View Client Portal Page</a></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
