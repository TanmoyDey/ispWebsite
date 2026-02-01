<?php
require_once 'config.php';

$sqlFile = 'database_extended.sql';
if (!file_exists($sqlFile)) {
    die("Error: SQL file not found.");
}

$sql = file_get_contents($sqlFile);

// Remove comments
$lines = explode("\n", $sql);
$cleanSql = "";
foreach ($lines as $line) {
    $line = trim($line);
    if (empty($line) || strpos($line, '--') === 0) continue;
    $cleanSql .= $line . "\n";
}

// Split by semicolon
$commands = explode(';', $cleanSql);

foreach ($commands as $command) {
    $command = trim($command);
    if (!empty($command)) {
        try {
            $pdo->exec($command);
            echo "Executed: " . substr($command, 0, 50) . "...\n";
        } catch (PDOException $e) {
            echo "Error executing command: " . $e->getMessage() . "\n";
        }
    }
}

echo "Database changes applied successfully.\n";
?>
