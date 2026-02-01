<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!csrf_verify()) {
        $message = "Invalid security token. Please try again.";
    } else {
    $site_name = $_POST['site_name'];
    $site_tagline = $_POST['site_tagline'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $facebook_url = $_POST['facebook_url'];
    $youtube_url = $_POST['youtube_url'];
    $footer_text = $_POST['footer_text'];
    $navbar_color = $_POST['navbar_color'];
    
    $packages_title = $_POST['packages_title'];
    $packages_subtitle = $_POST['packages_subtitle'];

    // New Fields
    $logo_width = (int)$_POST['logo_width'];
    $speed_title = $_POST['speed_title'];
    $speed_subtitle = $_POST['speed_subtitle'];
    $speed_bg_color = $_POST['speed_bg_color'];
    $speed_btn_url = $_POST['speed_btn_url'];

    // Visual Appearance
    // Visual Appearance
    $body_text_color = $_POST['body_text_color'] ?? '#374151';
    $heading_text_color = $_POST['heading_text_color'] ?? '#1f2937';
    $site_font = $_POST['site_font'] ?? 'Hind Siliguri';

    // Section Colors
    $packages_section_color = $_POST['packages_section_color'] ?? '#1f2937';
    $calc_section_color = $_POST['calc_section_color'] ?? '#1f2937';
    $calc_section_title = $_POST['calc_section_title'] ?? 'আপনার কতটুকু স্পিড প্রয়োজন?';
    $calc_section_subtitle = $_POST['calc_section_subtitle'] ?? 'আমাদের স্পিড ক্যালকুলেটর ব্যবহার করে জানুন।';
    $calc_btn_text = $_POST['calc_btn_text'] ?? 'ক্যালকুলেট করুন';
    $features_section_color = $_POST['features_section_color'] ?? '#1f2937';
    $services_section_color = $_POST['services_section_color'] ?? '#1f2937';
    $coverage_section_color = $_POST['coverage_section_color'] ?? '#1f2937';
    $site_online = (int)($_POST['site_online'] ?? 0);
    $server_alert_email = trim($_POST['server_alert_email'] ?? '');

    // Handle logo upload
    $logo_path = null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
        $filename = $_FILES['logo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'logo_' . time() . '.' . $ext;
            $upload_path = '../uploads/logo/' . $newname;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_path)) {
                $logo_path = 'uploads/logo/' . $newname;
            }
        }
    }
    
    // Handle Packages BG Upload
    $packages_bg_path = null;
     if (isset($_FILES['packages_bg']) && $_FILES['packages_bg']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['packages_bg']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
             // Create folder if not exists
             if (!file_exists('../uploads/misc')) mkdir('../uploads/misc', 0777, true);

            $newname = 'pkg_bg_' . time() . '.' . $ext;
            $upload_path = '../uploads/misc/' . $newname;
            
            if (move_uploaded_file($_FILES['packages_bg']['tmp_name'], $upload_path)) {
                $packages_bg_path = 'uploads/misc/' . $newname;
            }
        }
    }
    
    // Update settings
    $sql = "UPDATE site_settings SET site_online=?, site_name=?, site_tagline=?, phone=?, email=?, address=?, facebook_url=?, youtube_url=?, footer_text=?, navbar_color=?, packages_title=?, packages_subtitle=?, logo_width=?, speed_title=?, speed_subtitle=?, speed_bg_color=?, speed_btn_url=?, body_text_color=?, heading_text_color=?, site_font=?, packages_section_color=?, calc_section_color=?, calc_section_title=?, calc_section_subtitle=?, calc_btn_text=?, features_section_color=?, services_section_color=?, coverage_section_color=?, server_alert_email=?";
    $params = [$site_online, $site_name, $site_tagline, $phone, $email, $address, $facebook_url, $youtube_url, $footer_text, $navbar_color, $packages_title, $packages_subtitle, $logo_width, $speed_title, $speed_subtitle, $speed_bg_color, $speed_btn_url, $body_text_color, $heading_text_color, $site_font, $packages_section_color, $calc_section_color, $calc_section_title, $calc_section_subtitle, $calc_btn_text, $features_section_color, $services_section_color, $coverage_section_color, $server_alert_email ?: null];
    
    if ($logo_path) {
        $sql .= ", logo_path=?";
        $params[] = $logo_path;
    }
     if ($packages_bg_path) {
        $sql .= ", packages_bg_path=?";
        $params[] = $packages_bg_path;
    }
    
    $sql .= " WHERE id=1";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if (function_exists('clear_settings_cache')) clear_settings_cache();
        $message = "Settings updated successfully!";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'calc_section_title') !== false || strpos($e->getMessage(), 'calc_btn_text') !== false) {
            try {
                $pdo->exec("ALTER TABLE site_settings ADD COLUMN calc_section_title VARCHAR(255) DEFAULT 'আপনার কতটুকু স্পিড প্রয়োজন?'");
                $pdo->exec("ALTER TABLE site_settings ADD COLUMN calc_section_subtitle VARCHAR(255) DEFAULT 'আমাদের স্পিড ক্যালকুলেটর ব্যবহার করে জানুন।'");
                $pdo->exec("ALTER TABLE site_settings ADD COLUMN calc_btn_text VARCHAR(100) DEFAULT 'ক্যালকুলেট করুন'");
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $message = "Settings updated successfully! (Calc section columns added.)";
            } catch (PDOException $e2) {
                $message = "Error: " . $e2->getMessage() . " Run apply_calc_section_dynamic.php once.";
            }
        } elseif (strpos($e->getMessage(), 'server_alert_email') !== false) {
            try {
                $pdo->exec("ALTER TABLE site_settings ADD COLUMN server_alert_email VARCHAR(255) NULL DEFAULT NULL");
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                if (function_exists('clear_settings_cache')) clear_settings_cache();
                $message = "Settings updated successfully! (Server alert email column added.)";
            } catch (PDOException $e2) {
                $message = "Error: " . $e2->getMessage();
            }
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
    }
}

// Fetch current settings
$stmt = $pdo->query("SELECT * FROM site_settings WHERE id=1");
$settings = $stmt->fetch();

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Site Settings</h2>
    <p class="text-sm text-gray-500">Manage your general website information</p>
</div>

<?php if ($message): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p class="font-bold">Success</p>
        <p><?php echo $message; ?></p>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-700">General Information</h3>
    </div>
    
    <div class="p-6">
        <form action="settings.php" method="POST" enctype="multipart/form-data">
            <?php csrf_field(); ?>
            <!-- Website On/Off Toggle -->
            <div class="mb-8 p-4 rounded-lg border-2 <?php echo (int)($settings['site_online'] ?? 1) ? 'border-green-200 bg-green-50' : 'border-amber-200 bg-amber-50'; ?>">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h4 class="text-base font-semibold text-gray-800">হোমপেজ চালু/বন্ধ</h4>
                        <p class="text-sm text-gray-600 mt-1">বন্ধ করলে ভিজিটররা শুধু ইনডেক্স পেজে অফলাইন মেসেজ দেখবে। অ্যাডমিন সবসময় প্রবেশ করতে পারবেন।</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="site_online" value="0">
                        <input type="checkbox" name="site_online" value="1" <?php echo (int)($settings['site_online'] ?? 1) ? 'checked' : ''; ?> class="sr-only peer">
                        <div class="w-14 h-7 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                        <span class="ms-3 text-sm font-medium text-gray-700"><?php echo (int)($settings['site_online'] ?? 1) ? 'চালু আছে' : 'বন্ধ'; ?></span>
                    </label>
                </div>
            </div>

            <!-- Site Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Site Name</label>
                    <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name']); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                    <input type="text" name="site_tagline" value="<?php echo htmlspecialchars($settings['site_tagline']); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Navbar Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="navbar_color" value="<?php echo htmlspecialchars($settings['navbar_color'] ?? '#1e3a8a'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="navbar_color_text" value="<?php echo htmlspecialchars($settings['navbar_color'] ?? '#1e3a8a'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('navbar_color')[0].value = this.value">
                    </div>
                </div>
            </div>



            <hr class="my-8 border-gray-100">

            <!-- Visual Appearance -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Visual Appearance</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Font Family</label>
                     <select name="site_font" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        <option value="Hind Siliguri" <?php echo ($settings['site_font'] ?? 'Hind Siliguri') == 'Hind Siliguri' ? 'selected' : ''; ?>>Hind Siliguri (Bangla Default)</option>
                        <option value="Roboto" <?php echo ($settings['site_font'] ?? '') == 'Roboto' ? 'selected' : ''; ?>>Roboto</option>
                        <option value="Poppins" <?php echo ($settings['site_font'] ?? '') == 'Poppins' ? 'selected' : ''; ?>>Poppins</option>
                        <option value="Inter" <?php echo ($settings['site_font'] ?? '') == 'Inter' ? 'selected' : ''; ?>>Inter</option>
                        <option value="Tiro Bangla" <?php echo ($settings['site_font'] ?? '') == 'Tiro Bangla' ? 'selected' : ''; ?>>Tiro Bangla</option>
                     </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Body Text Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="body_text_color" value="<?php echo htmlspecialchars($settings['body_text_color'] ?? '#374151'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="body_text_color_text" value="<?php echo htmlspecialchars($settings['body_text_color'] ?? '#374151'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('body_text_color')[0].value = this.value">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heading/Title Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="heading_text_color" value="<?php echo htmlspecialchars($settings['heading_text_color'] ?? '#1f2937'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="heading_text_color_text" value="<?php echo htmlspecialchars($settings['heading_text_color'] ?? '#1f2937'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('heading_text_color')[0].value = this.value">
                    </div>
                </div>
            </div>



            <hr class="my-8 border-gray-100">

            <!-- Section Colors + স্পিড ক্যালকুলেটর সেকশন -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4" id="calc-section">Homepage Section Colors & স্পিড ক্যালকুলেটর</h3>
            <p class="text-sm text-gray-500 mb-4">হোমপেজের "আপনার কতটুকু স্পিড প্রয়োজন?" সেকশনের শিরোনাম, সাবটাইটেল ও বাটন টেক্সট নিচের ফিল্ড থেকে এডিট করুন।</p>
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Packages Title Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="packages_section_color" value="<?php echo htmlspecialchars($settings['packages_section_color'] ?? '#1f2937'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="packages_section_color_text" value="<?php echo htmlspecialchars($settings['packages_section_color'] ?? '#1f2937'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('packages_section_color')[0].value = this.value">
                    </div>
                </div>
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Speed Calc Title Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="calc_section_color" value="<?php echo htmlspecialchars($settings['calc_section_color'] ?? '#1f2937'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="calc_section_color_text" value="<?php echo htmlspecialchars($settings['calc_section_color'] ?? '#1f2937'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('calc_section_color')[0].value = this.value">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Speed Calculator Section – শিরোনাম</label>
                    <input type="text" name="calc_section_title" value="<?php echo htmlspecialchars($settings['calc_section_title'] ?? 'আপনার কতটুকু স্পিড প্রয়োজন?'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="আপনার কতটুকু স্পিড প্রয়োজন?">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">সাবটাইটেল</label>
                    <input type="text" name="calc_section_subtitle" value="<?php echo htmlspecialchars($settings['calc_section_subtitle'] ?? 'আমাদের স্পিড ক্যালকুলেটর ব্যবহার করে জানুন।'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">বাটন টেক্সট</label>
                    <input type="text" name="calc_btn_text" value="<?php echo htmlspecialchars($settings['calc_btn_text'] ?? 'ক্যালকুলেট করুন'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Why Us (Features) Title Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="features_section_color" value="<?php echo htmlspecialchars($settings['features_section_color'] ?? '#1f2937'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="features_section_color_text" value="<?php echo htmlspecialchars($settings['features_section_color'] ?? '#1f2937'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('features_section_color')[0].value = this.value">
                    </div>
                </div>
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Services Title Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="services_section_color" value="<?php echo htmlspecialchars($settings['services_section_color'] ?? '#1f2937'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="services_section_color_text" value="<?php echo htmlspecialchars($settings['services_section_color'] ?? '#1f2937'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('services_section_color')[0].value = this.value">
                    </div>
                </div>
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Coverage Title Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="coverage_section_color" value="<?php echo htmlspecialchars($settings['coverage_section_color'] ?? '#1f2937'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="coverage_section_color_text" value="<?php echo htmlspecialchars($settings['coverage_section_color'] ?? '#1f2937'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('coverage_section_color')[0].value = this.value">
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                <div class="flex items-center space-x-4">
                    <?php if ($settings['logo_path']): ?>
                        <div class="h-20 w-auto p-2 border rounded bg-gray-50">
                            <img src="../<?php echo $settings['logo_path']; ?>" alt="Logo" class="h-full object-contain">
                        </div>
                    <?php endif; ?>
                    <label class="cursor-pointer bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center gap-2">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span>Upload New Logo</span>
                        <input type="file" name="logo" accept="image/*" class="hidden" onchange="document.getElementById('file-name').textContent = this.files[0].name">
                    </label>
                    <span id="file-name" class="text-sm text-gray-600 font-medium"></span>
                    <span class="text-xs text-gray-400 ml-2">JPG, PNG, SVG allowed.</span>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Width (px)</label>
                <input type="number" name="logo_width" value="<?php echo htmlspecialchars($settings['logo_width'] ?? 150); ?>" class="w-32 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                <p class="text-xs text-gray-500 mt-1">Adjust the size of the logo in the header.</p>
            </div>

            <hr class="my-8 border-gray-100">

            <!-- Speed Test Section -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Speed Test Section (Home)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Section Title</label>
                     <input type="text" name="speed_title" value="<?php echo htmlspecialchars($settings['speed_title'] ?? 'আপনার ইন্টারনেট স্পিড চেক করুন'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Section Subtitle</label>
                     <input type="text" name="speed_subtitle" value="<?php echo htmlspecialchars($settings['speed_subtitle'] ?? 'সরাসরি সার্ভারের সাথে আপনার বর্তমান গতি পরীক্ষা করে দেখুন।'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Background Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="speed_bg_color" value="<?php echo htmlspecialchars($settings['speed_bg_color'] ?? '#6d28d9'); ?>" class="h-10 w-16 p-1 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="speed_bg_color_text" value="<?php echo htmlspecialchars($settings['speed_bg_color'] ?? '#6d28d9'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border uppercase" maxlength="7" oninput="document.getElementsByName('speed_bg_color')[0].value = this.value">
                    </div>
                </div>
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Button URL</label>
                     <input type="text" name="speed_btn_url" value="<?php echo htmlspecialchars($settings['speed_btn_url'] ?? 'https://fast.com'); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
            </div>

            <hr class="my-8 border-gray-100">

            <!-- Packages Page Settings -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Packages Page Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Page Header Title</label>
                    <input type="text" name="packages_title" value="<?php echo htmlspecialchars($settings['packages_title'] ?? ''); ?>" placeholder="আমাদের সুপার-ফাস্ট প্যাকেজসমূহ" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                 <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Page Subtitle / Description</label>
                    <textarea name="packages_subtitle" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-20"><?php echo htmlspecialchars($settings['packages_subtitle'] ?? ''); ?></textarea>
                </div>
                 <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Header Background Image</label>
                     <div class="flex items-center space-x-4">
                        <?php if (!empty($settings['packages_bg_path'])): ?>
                            <div class="h-20 w-32 p-1 border rounded bg-gray-50 overflow-hidden relative">
                                <img src="../<?php echo $settings['packages_bg_path']; ?>" alt="Packages BG" class="h-full w-full object-cover">
                            </div>
                        <?php endif; ?>
                        <label class="cursor-pointer bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                            <span>Upload New Background</span>
                            <input type="file" name="packages_bg" accept="image/*" class="hidden" onchange="document.getElementById('pkg-bg-name').textContent = this.files[0].name">
                        </label>
                         <span id="pkg-bg-name" class="text-sm text-gray-600 font-medium"></span>
                    </div>
                 </div>
            </div>

            <hr class="my-8 border-gray-100">

            <!-- Contact Info -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Contact Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($settings['phone']); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($settings['email']); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">সার্ভার ডাউন অ্যালার্ট ইমেইল (ঐচ্ছিক)</label>
                    <input type="email" name="server_alert_email" value="<?php echo htmlspecialchars($settings['server_alert_email'] ?? ''); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="chondon@gmail.com">
                    <p class="text-xs text-gray-500 mt-1">সার্ভার ডাউন থেকে রিকভার হলে এই ঠিকানায় ইমেইল যাবে। খালি রাখলে উপরের সাইট ইমেইল ব্যবহার হবে।</p>
                </div>
            </div>
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-24"><?php echo htmlspecialchars($settings['address']); ?></textarea>
            </div>

            <hr class="my-8 border-gray-100">

            <!-- Social & Footer -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Social & Footer</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">facebook.com/</span>
                        <input type="text" name="facebook_url" value="<?php echo htmlspecialchars(str_replace('https://facebook.com/', '', $settings['facebook_url'])); ?>" class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                    <input type="text" name="youtube_url" value="<?php echo htmlspecialchars($settings['youtube_url']); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="https://youtube.com/...">
                </div>
            </div>
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-1">Footer Text</label>
                <textarea name="footer_text" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-24"><?php echo htmlspecialchars($settings['footer_text']); ?></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-md transition">
                    Save Changes
                </button>
            </div>

        </form>
    </div>

<?php require_once 'includes/footer.php'; ?>
