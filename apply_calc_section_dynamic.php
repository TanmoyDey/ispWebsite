<?php
/**
 * স্পিড ক্যালকুলেটর সেকশন ডায়নামিক করতে একবার রান করুন।
 * Run once to add calc_section_title, calc_section_subtitle, calc_btn_text to site_settings.
 */
require_once 'config.php';

try {
    $sql = file_get_contents(__DIR__ . '/database_calc_section_dynamic.sql');
    $pdo->exec($sql);
    echo "Calc section dynamic columns added successfully. You can now edit the section from Admin → Settings.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "Columns already exist. Nothing to do.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
