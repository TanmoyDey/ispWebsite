<?php
require_once 'config.php';
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS ad_modal_settings (
        id INT PRIMARY KEY DEFAULT 1,
        is_active TINYINT(1) NOT NULL DEFAULT 0,
        image_path VARCHAR(255) DEFAULT NULL,
        link_url VARCHAR(500) DEFAULT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $pdo->exec("INSERT IGNORE INTO ad_modal_settings (id, is_active) VALUES (1, 0)");
    echo "ad_modal_settings table created/updated successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
