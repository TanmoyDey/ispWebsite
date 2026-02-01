<?php
require_once 'config.php';
try {
    $home = $pdo->query("SELECT COUNT(*) FROM packages WHERE category != 'corporate'")->fetchColumn();
    $corp = $pdo->query("SELECT COUNT(*) FROM packages WHERE category = 'corporate'")->fetchColumn();
    
    echo "Home Packages: $home\n";
    echo "Corporate Packages: $corp\n";
    
    if ($corp == 0) {
        echo "No corporate packages found! The section will be hidden.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
