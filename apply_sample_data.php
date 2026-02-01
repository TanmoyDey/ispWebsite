<?php
require_once 'config.php';

try {
    $sql = file_get_contents('add_sample_corporate_packages.sql');
    $pdo->exec($sql);
    echo "Successfully added sample Corporate Packages!";
} catch (PDOException $e) {
    echo "Error adding samples: " . $e->getMessage();
}
?>
