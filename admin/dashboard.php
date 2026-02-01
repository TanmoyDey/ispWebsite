<?php
// Toggle must run before any output (so redirect works)
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['toggle_site']) || isset($_POST['toggle_site'])) {
    if (isset($_SESSION['admin_id'])) {
        try {
            $col = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'site_online'");
            if ($col->rowCount() > 0) {
                $stmt = $pdo->query("SELECT site_online FROM site_settings WHERE id = 1");
                $current = (int)$stmt->fetchColumn();
                $new = $current ? 0 : 1;
                $pdo->prepare("UPDATE site_settings SET site_online = ? WHERE id = 1")->execute([$new]);
                if (function_exists('clear_settings_cache')) clear_settings_cache();
                $msg = $new ? 'site_on' : 'site_off';
            }
        } catch (PDOException $e) { }
    }
    header('Location: dashboard.php' . (isset($msg) ? '?' . $msg : ''));
    exit;
}

if (isset($_GET['toggle_live_chat']) || isset($_POST['toggle_live_chat'])) {
    if (isset($_SESSION['admin_id'])) {
        try {
            $col = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'live_chat_enabled'");
            if ($col->rowCount() === 0) {
                $pdo->exec("ALTER TABLE site_settings ADD COLUMN live_chat_enabled TINYINT(1) NOT NULL DEFAULT 1");
            }
            $stmt = $pdo->query("SELECT live_chat_enabled FROM site_settings WHERE id = 1");
            $current = $stmt ? (int)$stmt->fetchColumn() : 1;
            $new = $current ? 0 : 1;
            $pdo->prepare("UPDATE site_settings SET live_chat_enabled = ? WHERE id = 1")->execute([$new]);
            $msg = $new ? 'live_chat_on' : 'live_chat_off';
        } catch (PDOException $e) { }
    }
    header('Location: dashboard.php' . (isset($msg) ? '?' . $msg : ''));
    exit;
}

if (isset($_GET['toggle_ai_chat']) || isset($_POST['toggle_ai_chat'])) {
    if (isset($_SESSION['admin_id'])) {
        try {
            $col = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'ai_chat_enabled'");
            if ($col->rowCount() === 0) {
                $pdo->exec("ALTER TABLE site_settings ADD COLUMN ai_chat_enabled TINYINT(1) NOT NULL DEFAULT 1");
            }
            $stmt = $pdo->query("SELECT ai_chat_enabled FROM site_settings WHERE id = 1");
            $current = $stmt ? (int)$stmt->fetchColumn() : 1;
            $new = $current ? 0 : 1;
            $pdo->prepare("UPDATE site_settings SET ai_chat_enabled = ? WHERE id = 1")->execute([$new]);
            if (function_exists('clear_settings_cache')) clear_settings_cache();
            $msg = $new ? 'ai_chat_on' : 'ai_chat_off';
        } catch (PDOException $e) { }
    }
    header('Location: dashboard.php' . (isset($msg) ? '?' . $msg : ''));
    exit;
}

require_once 'includes/header.php';

// Fetch stats
$packageCount = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$coverageCount = $pdo->query("SELECT COUNT(*) FROM coverage_areas")->fetchColumn();
$messageCount = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

// Check if new tables exist
try {
    $servicesCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
    $featuresCount = $pdo->query("SELECT COUNT(*) FROM features")->fetchColumn();
    $heroCount = $pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn();
    $pendingOrdersCount = $pdo->query("SELECT COUNT(*) FROM package_orders WHERE status='pending'")->fetchColumn();
} catch (PDOException $e) {
    $servicesCount = 0; $featuresCount = 0; $heroCount = 0; $pendingOrdersCount = 0;
}

// Fetch recent orders
try {
    $recentOrders = $pdo->query("SELECT * FROM package_orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    $recentOrders = [];
}

// Fetch unread chat messages count
try {
    $chatUnreadCount = $pdo->query("SELECT COUNT(*) FROM chat_messages WHERE sender_type='guest' AND is_read=0")->fetchColumn();
} catch (PDOException $e) {
    $chatUnreadCount = 0;
}

// Fetch monthly analytics data for chart (last 6 months)
try {
    // Get monthly visitor counts
    $monthlyVisitors = $pdo->query("
        SELECT DATE_FORMAT(visit_date, '%Y-%m') as month, COUNT(DISTINCT ip_address) as count 
        FROM visitor_stats 
        WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY month 
        ORDER BY month ASC
    ")->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Get monthly order counts
    $monthlyOrders = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
        FROM package_orders 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY month 
        ORDER BY month ASC
    ")->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Prepare data for Morris chart (fill gaps with 0)
    $chartData = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $monthLabel = date('M Y', strtotime("-$i months"));
        $chartData[] = [
            'month' => $monthLabel,
            'visitors' => (int)($monthlyVisitors[$month] ?? 0),
            'orders' => (int)($monthlyOrders[$month] ?? 0)
        ];
    }
    $chartDataJson = json_encode($chartData);
} catch (PDOException $e) {
    $chartDataJson = '[]';
}

// Fetch latest messages
$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Server Uptime/Downtime – heartbeat কলাম থাকলে চেক করুন
$serverUptime = ['status' => 'up', 'last_seen' => null, 'down_since' => null];
try {
    $cols = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'server_last_heartbeat'");
    if ($cols->rowCount() > 0) {
        $stmt = $pdo->query("SELECT server_last_heartbeat, server_down_since FROM site_settings WHERE id = 1");
        $row = $stmt->fetch();
        $lastHeartbeat = $row['server_last_heartbeat'] ?? null;
        $downSince = $row['server_down_since'] ?? null;
        $serverUptime['last_seen'] = $lastHeartbeat;
        $serverUptime['down_since'] = $downSince;
        $DOWN_MIN = 5;
        if ($lastHeartbeat) {
            $gapMin = (time() - strtotime($lastHeartbeat)) / 60;
            if ($gapMin > $DOWN_MIN) {
                $serverUptime['status'] = 'down';
                if (!$downSince) {
                    $pdo->prepare("UPDATE site_settings SET server_down_since = ? WHERE id = 1")->execute([$lastHeartbeat]);
                    $serverUptime['down_since'] = $lastHeartbeat;
                }
            }
        }
    }
} catch (PDOException $e) { }
?>

<?php
$siteOnline = (int)($settings['site_online'] ?? 1);
$liveChatEnabled = (int)($settings['live_chat_enabled'] ?? 1);
$aiChatEnabled = 1;
try {
    $row = $pdo->query("SELECT site_online, live_chat_enabled FROM site_settings WHERE id=1")->fetch();
    if ($row) {
        $siteOnline = (int)($row['site_online'] ?? 1);
        $liveChatEnabled = isset($row['live_chat_enabled']) ? (int)$row['live_chat_enabled'] : 1;
    }
    $row2 = $pdo->query("SELECT ai_chat_enabled FROM site_settings WHERE id=1")->fetch();
    if ($row2 && isset($row2['ai_chat_enabled'])) {
        $aiChatEnabled = (int)$row2['ai_chat_enabled'];
    }
} catch (PDOException $e) { }
?>

<?php
// Server Health – লাইভ হোস্টিং সার্ভারের স্ট্যাটাস
$serverHealth = [];
$serverHealth['php_version'] = PHP_VERSION;
$serverHealth['server_software'] = $_SERVER['SERVER_SOFTWARE'] ?? 'N/A';
$serverHealth['https'] = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ? true : false;
$serverHealth['memory_limit'] = ini_get('memory_limit');
$serverHealth['max_execution'] = ini_get('max_execution_time');
$serverHealth['timezone'] = date_default_timezone_get();
$serverHealth['server_time'] = date('Y-m-d H:i:s');
$serverHealth['db_status'] = 'ok';
$serverHealth['mysql_version'] = null;
try {
    $serverHealth['mysql_version'] = $pdo->query('SELECT VERSION()')->fetchColumn();
} catch (PDOException $e) {
    $serverHealth['db_status'] = 'error';
    $serverHealth['db_error'] = $e->getMessage();
}
$serverHealth['disk_free'] = null;
$serverHealth['disk_total'] = null;
if (function_exists('disk_free_space') && function_exists('disk_total_space')) {
    try {
        $root = defined('ROOT_PATH') ? ROOT_PATH : (__DIR__ . '/..');
        $serverHealth['disk_free'] = @disk_free_space($root);
        $serverHealth['disk_total'] = @disk_total_space($root);
    } catch (Throwable $e) { }
}

?>
<!-- Page Header -->
<div class="mb-6 flex flex-wrap justify-between items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-sm text-gray-500">Overview & Statistics</p>
    </div>
    <!-- 1-Click Website On/Off + Live Chat Toggle -->
    <div class="flex items-center gap-3 flex-wrap">
        <?php if (isset($_GET['site_on'])): ?>
        <p class="text-sm text-green-600 font-medium">হোমপেজ চালু করা হয়েছে।</p>
        <?php elseif (isset($_GET['site_off'])): ?>
        <p class="text-sm text-amber-600 font-medium">হোমপেজ বন্ধ করা হয়েছে।</p>
        <?php elseif (isset($_GET['live_chat_on'])): ?>
        <p class="text-sm text-green-600 font-medium">লাইভ চ্যাট চালু করা হয়েছে।</p>
        <?php elseif (isset($_GET['live_chat_off'])): ?>
        <p class="text-sm text-amber-600 font-medium">লাইভ চ্যাট বন্ধ করা হয়েছে।</p>
        <?php elseif (isset($_GET['ai_chat_on'])): ?>
        <p class="text-sm text-green-600 font-medium">AI চ্যাটবট চালু করা হয়েছে।</p>
        <?php elseif (isset($_GET['ai_chat_off'])): ?>
        <p class="text-sm text-amber-600 font-medium">AI চ্যাটবট বন্ধ করা হয়েছে।</p>
        <?php endif; ?>
        <a href="dashboard.php?toggle_site=1" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm transition shadow-sm <?php echo $siteOnline ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-green-600 hover:bg-green-700 text-white'; ?>">
            <?php if ($siteOnline): ?>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
            হোমপেজ বন্ধ করুন
            <?php else: ?>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            হোমপেজ চালু করুন
            <?php endif; ?>
        </a>
        <a href="dashboard.php?toggle_live_chat=1" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm transition shadow-sm <?php echo $liveChatEnabled ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-green-600 hover:bg-green-700 text-white'; ?>">
            <?php if ($liveChatEnabled): ?>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            লাইভ চ্যাট বন্ধ করুন
            <?php else: ?>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            লাইভ চ্যাট চালু করুন
            <?php endif; ?>
        </a>
        <a href="dashboard.php?toggle_ai_chat=1" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm transition shadow-sm <?php echo $aiChatEnabled ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-green-600 hover:bg-green-700 text-white'; ?>">
            <?php if ($aiChatEnabled): ?>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
            AI চ্যাটবট বন্ধ করুন
            <?php else: ?>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
            AI চ্যাটবট চালু করুন
            <?php endif; ?>
        </a>
    </div>
</div>

<!-- Stats Grid (Info Boxes) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">

    <!-- Pending Orders -->
    <a href="orders.php" class="block">
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-red-500 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Pending Orders</p>
                <h3 class="text-3xl font-bold text-red-600 mt-1"><?php echo $pendingOrdersCount; ?></h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
        </div>
    </a>
    
    <!-- Packages -->
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500 flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-gray-500 uppercase">Packages</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?php echo $packageCount; ?></h3>
        </div>
        <div class="h-12 w-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        </div>
    </div>

    <!-- Active Services -->
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-emerald-500 flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-gray-500 uppercase">Services</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?php echo $servicesCount; ?></h3>
        </div>
        <div class="h-12 w-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
        </div>
    </div>

    <!-- Features -->
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-purple-500 flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-gray-500 uppercase">Features</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?php echo $featuresCount; ?></h3>
        </div>
        <div class="h-12 w-12 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
        </div>
    </div>

    <!-- Live Chat Messages -->
    <a href="chat.php" class="block">
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-yellow-500 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Unread Chats</p>
                <h3 id="chat-unread-count" class="text-3xl font-bold text-gray-800 mt-1"><?php echo $chatUnreadCount; ?></h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
        </div>
    </a>

    <!-- স্পিড ক্যালকুলেটর সেকশন কন্ট্রোল -->
    <a href="settings.php#calc-section" class="block">
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-violet-500 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">হোমপেজ সেকশন</p>
                <h3 class="text-lg font-bold text-gray-800 mt-1">স্পিড ক্যালকুলেটর সেটিংস</h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-violet-100 text-violet-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </a>

    <?php if (function_exists('has_permission') && has_permission('settings')): ?>
    <!-- bKash Gateway -->
    <a href="bkash_settings.php" class="block">
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-pink-500 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">bKash Gateway</p>
                <h3 class="text-lg font-bold text-gray-800 mt-1">সেটিংস</h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
    </a>

    <!-- Nagad Gateway -->
    <a href="nagad_settings.php" class="block">
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-orange-500 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Nagad Gateway</p>
                <h3 class="text-lg font-bold text-gray-800 mt-1">সেটিংস</h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
    </a>
    <?php endif; ?>

</div>

<!-- Server Health – হোস্টিং সার্ভার হেলথ -->
<div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 mb-8">
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-slate-50 to-gray-50">
        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </span>
            হোস্টিং সার্ভার হেলথ
        </h3>
        <p class="text-xs text-gray-500 mt-1">লাইভ সার্ভারে হোস্ট করলে এখানে স্ট্যাটাস দেখাবে।</p>
    </div>
    <div class="p-6">
        <!-- Uptime / Downtime -->
        <?php
        $uptimeStatus = $serverUptime['status'];
        $lastSeen = $serverUptime['last_seen'];
        $downSince = $serverUptime['down_since'];
        ?>
        <div class="mb-6 p-4 rounded-xl border-2 <?php echo $uptimeStatus === 'up' ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'; ?>">
            <div class="flex items-center gap-3">
                <span class="w-12 h-12 rounded-xl <?php echo $uptimeStatus === 'up' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'; ?> flex items-center justify-center shrink-0">
                    <?php if ($uptimeStatus === 'up'): ?>
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <?php else: ?>
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <?php endif; ?>
                </span>
                <div>
                    <p class="text-sm font-medium text-gray-600">সার্ভার স্ট্যাটাস</p>
                    <p class="text-xl font-bold <?php echo $uptimeStatus === 'up' ? 'text-green-700' : 'text-red-700'; ?>">
                        <?php echo $uptimeStatus === 'up' ? 'Up' : 'Down'; ?>
                    </p>
                    <?php if ($lastSeen): ?>
                    <p class="text-xs text-gray-500 mt-0.5">শেষ দেখা: <?php echo date('d M Y, H:i', strtotime($lastSeen)); ?></p>
                    <?php endif; ?>
                    <p class="text-xs text-gray-500 mt-0.5">সার্ভার ডাউন হলে অ্যাডমিনের কাছে ইমেইল যাবে।</p>
                    <?php if ($uptimeStatus === 'down' && $downSince): ?>
                    <p class="text-xs text-red-600 mt-0.5">ডাউন সিন্স: <?php echo date('d M Y, H:i', strtotime($downSince)); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">PHP Version</p>
                    <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($serverHealth['php_version']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">Server</p>
                    <p class="text-sm font-semibold text-gray-800 truncate" title="<?php echo htmlspecialchars($serverHealth['server_software']); ?>"><?php echo htmlspecialchars($serverHealth['server_software']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-lg <?php echo $serverHealth['db_status'] === 'ok' ? 'bg-green-50 border border-green-100' : 'bg-red-50 border border-red-100'; ?>">
                <span class="w-10 h-10 rounded-lg <?php echo $serverHealth['db_status'] === 'ok' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'; ?> flex items-center justify-center shrink-0">
                    <?php if ($serverHealth['db_status'] === 'ok'): ?>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <?php else: ?>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    <?php endif; ?>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">Database</p>
                    <p class="text-sm font-semibold <?php echo $serverHealth['db_status'] === 'ok' ? 'text-green-800' : 'text-red-800'; ?>">
                        <?php echo $serverHealth['db_status'] === 'ok' ? 'Connected' : 'Error'; ?>
                        <?php if ($serverHealth['mysql_version']): ?> · <?php echo htmlspecialchars($serverHealth['mysql_version']); ?><?php endif; ?>
                    </p>
                    <?php if ($serverHealth['db_status'] !== 'ok' && !empty($serverHealth['db_error'])): ?>
                    <p class="text-xs text-red-600 mt-0.5 truncate" title="<?php echo htmlspecialchars($serverHealth['db_error']); ?>"><?php echo htmlspecialchars($serverHealth['db_error']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg <?php echo $serverHealth['https'] ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-600'; ?> flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">HTTPS</p>
                    <p class="text-sm font-semibold <?php echo $serverHealth['https'] ? 'text-green-800' : 'text-amber-800'; ?>"><?php echo $serverHealth['https'] ? 'On' : 'Off'; ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">⏱</span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">Memory Limit</p>
                    <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($serverHealth['memory_limit']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">⏲</span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">Max Execution</p>
                    <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($serverHealth['max_execution']); ?>s</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">🕐</span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">Server Time</p>
                    <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($serverHealth['server_time']); ?></p>
                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars($serverHealth['timezone']); ?></p>
                </div>
            </div>
            <?php if ($serverHealth['disk_free'] !== null && $serverHealth['disk_total'] !== null): ?>
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                <span class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase">Disk Space</p>
                    <?php
                    $free_gb = round($serverHealth['disk_free'] / (1024**3), 2);
                    $total_gb = round($serverHealth['disk_total'] / (1024**3), 2);
                    $used_pct = $total_gb > 0 ? round((($total_gb - $free_gb) / $total_gb) * 100) : 0;
                    $disk_ok = $free_gb > 1 && $used_pct < 90;
                    ?>
                    <p class="text-sm font-semibold text-gray-800"><?php echo $free_gb; ?> GB free / <?php echo $total_gb; ?> GB</p>
                    <div class="mt-1 h-1.5 bg-gray-200 rounded-full overflow-hidden"><div class="h-full rounded-full <?php echo $disk_ok ? 'bg-green-500' : 'bg-amber-500'; ?>" style="width: <?php echo min(100, $used_pct); ?>%;"></div></div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Analytics Chart Section -->
<div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 mb-8 p-4">
    <div class="mb-3">
        <h3 class="text-base font-semibold text-gray-800">Monthly Analytics</h3>
        <p class="text-xs text-gray-500">Visitors and order requests</p>
    </div>
    <div style="height: 180px;">
        <canvas id="analytics-chart"></canvas>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
        <a href="orders.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium">Customer</th>
                    <th class="px-6 py-3 font-medium">Package</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($recentOrders as $order): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                        <?php echo date('M d, h:i A', strtotime($order['created_at'])); ?>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <?php echo htmlspecialchars($order['customer_name']); ?>
                        <div class="text-xs text-gray-500"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                            <?php echo htmlspecialchars($order['package_name']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <?php
                        $status_colors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'contacted' => 'bg-blue-100 text-blue-800',
                            'connected' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800'
                        ];
                        $color_class = $status_colors[$order['status']] ?? 'bg-gray-100 text-gray-800';
                        ?>
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $color_class; ?>">
                            <?php echo htmlspecialchars($order['status']); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentOrders)): ?>
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">No orders found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Messages Table -->
<div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <h3 class="text-lg font-semibold text-gray-800">Recent Messages</h3>
        <a href="messages.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium">Phone</th>
                    <th class="px-6 py-3 font-medium">Message</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($messages as $msg): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                        <?php echo date('M d, Y', strtotime($msg['created_at'])); ?>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <?php echo htmlspecialchars($msg['phone']); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="block truncate max-w-xs"><?php echo htmlspecialchars($msg['message']); ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?>
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">No messages found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Initialize Chart.js
document.addEventListener('DOMContentLoaded', function() {
    const chartData = <?php echo $chartDataJson; ?>;
    
    const ctx = document.getElementById('analytics-chart');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.month),
            datasets: [
                {
                    label: 'Visitors',
                    data: chartData.map(d => d.visitors),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Orders',
                    data: chartData.map(d => d.orders),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { boxWidth: 12, font: { size: 11 } }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { font: { size: 10 } }
                },
                x: {
                    ticks: { font: { size: 10 } }
                }
            }
        }
    });
});
</script>

<script>
// Auto-update chat unread count
function updateChatCount() {
    fetch('../api/chat_api.php?action=get_unread_count')
        .then(res => res.json())
        .then(data => {
            if (data.count !== undefined) {
                document.getElementById('chat-unread-count').textContent = data.count;
            }
        })
        .catch(err => console.error('Chat count update failed:', err));
}

// Poll every 5 seconds
setInterval(updateChatCount, 5000);
</script>

<?php require_once 'includes/footer.php'; ?>
