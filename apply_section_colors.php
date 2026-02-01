<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_section_colors.sql');
    $pdo->exec($sql);
    echo "Database section colors updated successfully.";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
