<?php
require_once 'config.php';
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS nagad_settings (
        id INT PRIMARY KEY DEFAULT 1,
        is_active TINYINT(1) NOT NULL DEFAULT 0,
        is_sandbox TINYINT(1) NOT NULL DEFAULT 1,
        merchant_id VARCHAR(100) DEFAULT NULL,
        merchant_number VARCHAR(50) DEFAULT NULL,
        public_key TEXT DEFAULT NULL,
        private_key TEXT DEFAULT NULL,
        base_url VARCHAR(255) DEFAULT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $pdo->exec("INSERT IGNORE INTO nagad_settings (id, is_active, is_sandbox) VALUES (1, 0, 1)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS nagad_transactions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        payment_ref_id VARCHAR(100) DEFAULT NULL,
        merchant_invoice VARCHAR(255) NOT NULL,
        amount DECIMAL(12,2) NOT NULL,
        status VARCHAR(50) NOT NULL,
        raw_response TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Nagad tables created successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
