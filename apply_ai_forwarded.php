<?php
require_once 'config.php';
try {
    $sql = file_get_contents(__DIR__ . '/database_ai_forwarded.sql');
    $pdo->exec($sql);
    echo "ai_forwarded_queries table created/verified. AI অফ-টপিক প্রশ্ন অ্যাডমিনের কাছে সেভ হবে।<br><a href='admin/ai_forwarded.php'>AI Forwarded দেখুন</a>";
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
