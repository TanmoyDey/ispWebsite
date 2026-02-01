<?php
require_once 'config.php';

echo "<h2>Applying Payment Icon Database Update...</h2>";

try {
    $sql = file_get_contents('database_payment_icon_update.sql');
    $pdo->exec($sql);
    
    echo "<p style='color: green;'>✅ Payment methods table updated with icon_image_path column!</p>";
    echo "<p><a href='admin/payment_settings.php'>Go to Payment Settings</a></p>";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "<p style='color: orange;'>⚠️ Column 'icon_image_path' already exists (Skipped).</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
}
?>
