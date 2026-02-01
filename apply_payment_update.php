<?php
require_once 'config.php';

echo "<h2>Applying Payment Page Database Update...</h2>";

try {
    $sql = file_get_contents('database_payment_update.sql');
    $pdo->exec($sql);
    
    echo "<p style='color: green;'>✅ Payment page tables created successfully!</p>";
    echo "<p style='color: green;'>✅ Default settings, methods, and instructions added!</p>";
    echo "<p><a href='admin/payment_settings.php'>Go to Payment Settings</a> | <a href='payment.php'>View Payment Page</a></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
