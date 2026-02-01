<?php
require_once 'config.php';

echo "<h2>Applying Contact Page Database Update...</h2>";

try {
    $sql = file_get_contents('database_contact_update.sql');
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ Contact page settings added successfully!</p>";
    echo "<p><a href='admin/contact_settings.php'>Go to Contact Settings</a> | <a href='contact.php'>View Contact Page</a></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
