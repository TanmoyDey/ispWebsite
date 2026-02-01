-- AI Chat: অফ-টপিক প্রশ্ন অ্যাডমিনের কাছে ফরওয়ার্ড করার টেবিল
CREATE TABLE IF NOT EXISTS ai_forwarded_queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
