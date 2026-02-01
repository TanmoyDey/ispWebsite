-- স্পিড ক্যালকুলেটর সেকশন ডায়নামিক টেক্সট (আপনার কতটুকু স্পিড প্রয়োজন?)
-- Run apply_calc_section_dynamic.php once to add these columns.

ALTER TABLE site_settings ADD COLUMN calc_section_title VARCHAR(255) DEFAULT 'আপনার কতটুকু স্পিড প্রয়োজন?';
ALTER TABLE site_settings ADD COLUMN calc_section_subtitle VARCHAR(255) DEFAULT 'আমাদের স্পিড ক্যালকুলেটর ব্যবহার করে জানুন।';
ALTER TABLE site_settings ADD COLUMN calc_btn_text VARCHAR(100) DEFAULT 'ক্যালকুলেট করুন';
