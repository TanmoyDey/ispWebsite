<?php
require_once 'config.php';

echo "<h2>Applying Offers Database...</h2>";

$sql = file_get_contents('database_offers.sql');
// Remove comments and split by semicolon (careful with ; inside strings - this file has none)
$lines = explode("\n", $sql);
$clean = '';
foreach ($lines as $line) {
    $t = trim($line);
    if ($t === '' || strpos($t, '--') === 0) continue;
    $clean .= $line . "\n";
}
$commands = array_filter(array_map('trim', explode(';', $clean)));

foreach ($commands as $cmd) {
    if ($cmd === '') continue;
    try {
        $pdo->exec($cmd . ';');
        echo "<p style='color: green;'>✅ Executed: " . substr(str_replace(["\r", "\n"], ' ', $cmd), 0, 60) . "...</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠ " . $e->getMessage() . "</p>";
    }
}

echo "<p style='color: green;'><strong>Offers database setup complete.</strong></p>";
echo "<p><a href='admin/offers.php'>Go to Admin → Offers</a> | <a href='offers.php'>View Offers Page</a></p>";
?>
