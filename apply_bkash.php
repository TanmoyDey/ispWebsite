<?php
require_once 'config.php';
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS bkash_settings (
        id INT PRIMARY KEY DEFAULT 1,
        is_active TINYINT(1) NOT NULL DEFAULT 0,
        is_sandbox TINYINT(1) NOT NULL DEFAULT 1,
        app_key VARCHAR(255) DEFAULT NULL,
        app_secret VARCHAR(255) DEFAULT NULL,
        username VARCHAR(255) DEFAULT NULL,
        password VARCHAR(255) DEFAULT NULL,
        base_url VARCHAR(255) DEFAULT 'https://tokenized.sandbox.bka.sh/v1.2.0-beta',
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $pdo->exec("INSERT IGNORE INTO bkash_settings (id, is_active, is_sandbox) VALUES (1, 0, 1)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS bkash_transactions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        payment_id VARCHAR(100) DEFAULT NULL,
        trx_id VARCHAR(100) DEFAULT NULL,
        merchant_invoice VARCHAR(255) NOT NULL,
        amount DECIMAL(12,2) NOT NULL,
        status VARCHAR(50) NOT NULL,
        customer_msisdn VARCHAR(20) DEFAULT NULL,
        raw_response TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "bKash tables created successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
