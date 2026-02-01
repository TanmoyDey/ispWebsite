<?php
require_once 'config.php';
try {
    $sql = file_get_contents(__DIR__ . '/database_ai_chat_training.sql');
    $pdo->exec($sql);
    echo "ai_chat_training টেবিল তৈরি হয়েছে। অ্যাডমিন থেকে AI চ্যাটবট ট্রেনিং যোগ/এডিট করতে পারবেন।<br><a href='admin/ai_chat_training.php'>AI চ্যাট ট্রেনিং</a>";
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
