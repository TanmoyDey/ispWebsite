-- ট্র্যাফিক মিনিট-ওয়াইজ লগ (ডিডওএস / স্পাইক চেকের জন্য)
CREATE TABLE IF NOT EXISTS traffic_minutes (
    bucket_time VARCHAR(20) PRIMARY KEY COMMENT 'Y-m-d H:i',
    request_count INT NOT NULL DEFAULT 0
);

-- site_settings এ কারেন্ট মিনিটের কাউন্ট (প্রতি রিকোয়েস্টে আপডেট) – কলাম আগে থাকলে আলাদা করে যোগ করবেন না; PHP অটো যোগ করবে।
-- ALTER TABLE site_settings ADD COLUMN traffic_current_bucket VARCHAR(20) DEFAULT NULL;
-- ALTER TABLE site_settings ADD COLUMN traffic_current_count INT NOT NULL DEFAULT 0;
