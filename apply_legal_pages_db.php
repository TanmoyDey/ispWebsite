<?php
require_once 'config.php';
echo "<h2>Applying Legal Pages (Privacy & Terms)...</h2>";

$sql = file_get_contents('database_legal_pages.sql');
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
        echo "<p style='color:green'>✅ Executed.</p>";
    } catch (PDOException $e) {
        echo "<p style='color:orange'>⚠ " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
echo "<p><strong>Done.</strong> <a href='admin/legal_pages.php'>Admin → Legal Pages</a> | <a href='privacy.php'>Privacy</a> | <a href='terms.php'>Terms</a></p>";
?>
