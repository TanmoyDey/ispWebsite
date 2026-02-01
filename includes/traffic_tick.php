<?php
/**
 * ট্র্যাফিক কাউন্টার – স্পিডের জন্য ১-in-১০ স্যাম্পলিং; ডিডওএস চেকের জন্য।
 * অ্যাডমিন রিকোয়েস্ট কাউন্ট হয় না।
 */
if (!isset($pdo) || php_sapi_name() === 'cli') {
    return;
}
$uri = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($uri, '/admin') !== false) {
    return;
}
// ৯০% রিকোয়েস্টে DB ছুঁই না – স্পিড অপটিমাইজ
if (rand(1, 10) !== 1) {
    return;
}
$inc = 10; // স্যাম্পল অনুযায়ী আনুমানিক কাউন্ট
try {
    $bucket = date('Y-m-d H:i');
    $stmt = $pdo->query("SHOW TABLES LIKE 'traffic_minutes'");
    if ($stmt->rowCount() === 0) {
        $pdo->exec("CREATE TABLE traffic_minutes (bucket_time VARCHAR(20) PRIMARY KEY, request_count INT NOT NULL DEFAULT 0)");
    }
    $col = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'traffic_current_bucket'");
    if ($col->rowCount() === 0) {
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN traffic_current_bucket VARCHAR(20) DEFAULT NULL");
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN traffic_current_count INT NOT NULL DEFAULT 0");
    }
    $row = $pdo->query("SELECT traffic_current_bucket, traffic_current_count FROM site_settings WHERE id = 1")->fetch();
    $prevBucket = $row['traffic_current_bucket'] ?? null;
    if ($prevBucket !== null && $prevBucket !== $bucket) {
        $count = (int)($row['traffic_current_count'] ?? 0);
        $ins = $pdo->prepare("INSERT INTO traffic_minutes (bucket_time, request_count) VALUES (?, ?) ON DUPLICATE KEY UPDATE request_count = request_count + VALUES(request_count)");
        $ins->execute([$prevBucket, $count]);
    }
    $pdo->prepare("UPDATE site_settings SET traffic_current_bucket = ?, traffic_current_count = IF(traffic_current_bucket = ?, traffic_current_count + ?, ?) WHERE id = 1")->execute([$bucket, $bucket, $inc, $inc]);
} catch (PDOException $e) {
    // নিঃশব্দে ব্যর্থ
}
