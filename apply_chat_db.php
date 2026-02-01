<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_add_chat.sql');
    $pdo->exec($sql);
    echo "Chat tables created successfully!";
} catch (PDOException $e) {
    die("Error creating chat tables: " . $e->getMessage());
}
?>
