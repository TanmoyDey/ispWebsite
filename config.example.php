<?php
/**
 * Configuration example for BOL (Baizid Online).
 * Copy this file to config.php and fill in your values.
 * Do not commit config.php to Git.
 */

define('APP_VERSION', '1.0.0');

// Admin URL security: admin login page only opens with this key. Leave empty to disable check.
define('ADMIN_SECRET_KEY', 'your-secret-key-here');

// Database
$host = 'localhost';
$db   = 'bol_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES    => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed. Check config.php.");
}

// Settings cache (60 sec TTL)
$settings_cache_path = __DIR__ . '/cache/settings_cache.dat';
$settings_cache_ttl = 60;
if (!function_exists('clear_settings_cache')) {
    function clear_settings_cache() {
        @unlink(__DIR__ . '/cache/settings_cache.dat');
    }
}
$settings = null;
if (is_file($settings_cache_path) && (time() - filemtime($settings_cache_path)) < $settings_cache_ttl) {
    $c = @file_get_contents($settings_cache_path);
    if ($c !== false) {
        $settings = @unserialize($c);
    }
}
if (!is_array($settings)) {
    try {
        $stmt = $pdo->query("SELECT * FROM site_settings WHERE id=1");
        $settings = $stmt->fetch();
        if (is_array($settings)) {
            if (!is_dir(__DIR__ . '/cache')) {
                @mkdir(__DIR__ . '/cache', 0755, true);
            }
            @file_put_contents($settings_cache_path, serialize($settings));
        }
    } catch (PDOException $e) { }
}
if (!is_array($settings)) {
    $settings = [
        'site_online' => 1,
        'live_chat_enabled' => 1,
        'site_name' => 'বায়েজিদ অনলাইন',
        'site_tagline' => 'চট্টগ্রামের নম্বর ১ হাইস্পীড ইন্টারনেট',
        'logo_path' => null,
        'phone' => '01XXX-XXXXXX',
        'email' => 'support@example.com',
        'address' => 'Your address',
        'facebook_url' => '#',
        'youtube_url' => '#',
        'footer_text' => 'Footer text.',
        'calc_section_title' => 'আপনার কতটুকু স্পিড প্রয়োজন?',
        'calc_section_subtitle' => 'আমাদের স্পিড ক্যালকুলেটর ব্যবহার করে জানুন।',
        'calc_btn_text' => 'ক্যালকুলেট করুন'
    ];
}

// Popup Ad Modal
$ad_modal = ['is_active' => 0, 'image_path' => null, 'link_url' => null];
try {
    $stmt = $pdo->query("SELECT * FROM ad_modal_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $ad_modal = $row;
    }
} catch (PDOException $e) { }

// bKash Payment Gateway
$bkash_settings = ['is_active' => 0, 'is_sandbox' => 1, 'app_key' => '', 'app_secret' => '', 'username' => '', 'password' => '', 'base_url' => 'https://tokenized.sandbox.bka.sh/v1.2.0-beta'];
try {
    $stmt = $pdo->query("SELECT * FROM bkash_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $bkash_settings = $row;
    }
} catch (PDOException $e) { }

// Nagad Payment Gateway
$nagad_settings = ['is_active' => 0, 'is_sandbox' => 1, 'merchant_id' => '', 'merchant_number' => '', 'public_key' => '', 'private_key' => '', 'base_url' => ''];
try {
    $stmt = $pdo->query("SELECT * FROM nagad_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $nagad_settings = $row;
    }
} catch (PDOException $e) { }

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/csrf.php';

// Traffic tick (front-end only, sampled for performance)
if (php_sapi_name() !== 'cli' && !defined('SKIP_TRAFFIC_TICK') && strpos($_SERVER['REQUEST_URI'] ?? '', '/admin') === false) {
    require_once __DIR__ . '/includes/traffic_tick.php';
}
