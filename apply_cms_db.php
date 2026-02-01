<?php
require_once 'config.php';

$sql = file_get_contents('database_cms_update.sql');

// Split SQL by semicolon to execute statements individually (basic approach)
// This helps with ALTER TABLE commands that might fail if column exists, preventing subsequent commands from running in a single exec call.
$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $stmt) {
    if (!empty($stmt)) {
        try {
            $pdo->exec($stmt);
            echo "Executed: " . substr($stmt, 0, 50) . "...\n";
        } catch (PDOException $e) {
            echo "Error (might be expected): " . $e->getMessage() . "\n";
        }
    }
}
echo "CMS Database updates applied.";
?>
