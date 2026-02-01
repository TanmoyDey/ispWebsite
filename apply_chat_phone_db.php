<?php
require_once 'config.php';

try {
    $sql = file_get_contents('database_add_chat_phone.sql');
    $pdo->exec($sql);
    echo "Chat table updated successfully!";
} catch (PDOException $e) {
    echo "Note: " . $e->getMessage();
}
?>
