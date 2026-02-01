-- AI চ্যাটবট ট্রেনিং: অ্যাডমিন যেকোনো কীওয়ার্ড ও উত্তর যোগ করতে পারবে
CREATE TABLE IF NOT EXISTS ai_chat_training (
    id INT AUTO_INCREMENT PRIMARY KEY,
    keywords VARCHAR(1000) NOT NULL COMMENT 'কমা দিয়ে আলাদা কীওয়ার্ড, যেকোনো ম্যাচ হলে এই উত্তর দেবে',
    response TEXT NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
