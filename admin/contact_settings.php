<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Handle hero background image upload
        $contact_hero_bg_path = $settings['contact_hero_bg_path'] ?? null;
        if (isset($_FILES['contact_hero_bg']) && $_FILES['contact_hero_bg']['error'] == 0) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileName = 'contact_hero_' . time() . '_' . basename($_FILES['contact_hero_bg']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['contact_hero_bg']['tmp_name'], $targetPath)) {
                $contact_hero_bg_path = 'uploads/' . $fileName;
            }
        }
        
        // Update contact settings
        $stmt = $pdo->prepare("UPDATE site_settings SET 
            contact_hero_title = ?,
            contact_hero_subtitle = ?,
            contact_hero_bg_path = ?,
            office_address = ?,
            office_icon = ?,
            helpline_phone = ?,
            helpline_hours = ?,
            helpline_icon = ?,
            contact_email = ?,
            contact_email_subtitle = ?,
            contact_email_icon = ?,
            google_maps_embed_url = ?,
            contact_form_bg_color = ?
            WHERE id = 1");
        
        $stmt->execute([
            $_POST['contact_hero_title'],
            $_POST['contact_hero_subtitle'],
            $contact_hero_bg_path,
            $_POST['office_address'],
            $_POST['office_icon'],
            $_POST['helpline_phone'],
            $_POST['helpline_hours'],
            $_POST['helpline_icon'],
            $_POST['contact_email'],
            $_POST['contact_email_subtitle'],
            $_POST['contact_email_icon'],
            $_POST['google_maps_embed_url'],
            $_POST['contact_form_bg_color']
        ]);
        
        $success = "Contact settings updated successfully!";
        
        // Refresh settings
        $stmt = $pdo->query("SELECT * FROM site_settings WHERE id=1");
        $settings = $stmt->fetch();
    } catch (PDOException $e) {
        $error = "Error updating settings: " . $e->getMessage();
    }
}

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Contact Page Settings</h2>
    <p class="text-sm text-gray-500">Manage all contact page content and settings</p>
</div>

<?php if ($success): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
        <p class="font-bold">Success!</p>
        <p><?php echo $success; ?></p>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
        <p class="font-bold">Error!</p>
        <p><?php echo $error; ?></p>
    </div>
<?php endif; ?>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        
        <!-- Hero Section -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-blue-500 to-blue-600">
                <h3 class="font-semibold text-white">🎨 Hero Section</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Title</label>
                    <input type="text" name="contact_hero_title" value="<?php echo htmlspecialchars($settings['contact_hero_title'] ?? 'আমাদের সাথে যোগাযোগ করুন'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Subtitle</label>
                    <textarea name="contact_hero_subtitle" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border"><?php echo htmlspecialchars($settings['contact_hero_subtitle'] ?? 'যেকোনো প্রশ্ন, নতুন সংযোগ অথবা টেকনিক্যাল সাপোর্টের জন্য আমরা ২৪/৭ আপনার পাশে আছি।'); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Background Image</label>
                    <?php if (!empty($settings['contact_hero_bg_path'])): ?>
                        <div class="mb-2">
                            <img src="../<?php echo htmlspecialchars($settings['contact_hero_bg_path']); ?>" alt="Current" class="h-24 rounded border">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="contact_hero_bg" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>
        </div>

        <!-- Office Info -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-blue-500 to-blue-600">
                <h3 class="font-semibold text-white">📍 Office Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Office Icon (Emoji)</label>
                    <input type="text" name="office_icon" value="<?php echo htmlspecialchars($settings['office_icon'] ?? '📍'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border text-center text-2xl">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Office Address</label>
                    <textarea name="office_address" rows="3" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border"><?php echo htmlspecialchars($settings['office_address'] ?? 'মুন্সেফ বাজার, পটিয়া, চট্টগ্রাম, বাংলাদেশ।'); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Helpline Info -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-yellow-500 to-yellow-600">
                <h3 class="font-semibold text-white">📞 Helpline Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Helpline Icon (Emoji)</label>
                    <input type="text" name="helpline_icon" value="<?php echo htmlspecialchars($settings['helpline_icon'] ?? '📞'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border text-center text-2xl">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="helpline_phone" value="<?php echo htmlspecialchars($settings['helpline_phone'] ?? '01979-677779'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Working Hours</label>
                    <input type="text" name="helpline_hours" value="<?php echo htmlspecialchars($settings['helpline_hours'] ?? 'সকাল ৯টা - রাত ১০টা'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
            </div>
        </div>

        <!-- Email Info -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-blue-500 to-blue-600">
                <h3 class="font-semibold text-white">📧 Email Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Icon (Emoji)</label>
                    <input type="text" name="contact_email_icon" value="<?php echo htmlspecialchars($settings['contact_email_icon'] ?? '📧'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border text-center text-2xl">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? 'info@baizidonline.com'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Subtitle</label>
                    <input type="text" name="contact_email_subtitle" value="<?php echo htmlspecialchars($settings['contact_email_subtitle'] ?? 'সবসময় উত্তর পাবেন'); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                </div>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden xl:col-span-2">
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-green-500 to-green-600">
                <h3 class="font-semibold text-white">🗺️ Google Maps</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Maps Embed URL</label>
                    <input type="text" name="google_maps_embed_url" value="<?php echo htmlspecialchars($settings['google_maps_embed_url'] ?? ''); ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    <p class="text-xs text-gray-500 mt-1">Get embed URL from Google Maps → Share → Embed a map</p>
                </div>
            </div>
        </div>

        <!-- Form Styling -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-purple-500 to-purple-600">
                <h3 class="font-semibold text-white">🎨 Form Styling</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Form Background Color</label>
                    <div class="flex gap-2">
                        <input type="color" name="contact_form_bg_color" value="<?php echo htmlspecialchars($settings['contact_form_bg_color'] ?? '#1e3a8a'); ?>" class="h-12 w-20 rounded border border-gray-300">
                        <input type="text" value="<?php echo htmlspecialchars($settings['contact_form_bg_color'] ?? '#1e3a8a'); ?>" readonly class="flex-1 rounded-md border-gray-300 shadow-sm p-2.5 border bg-gray-50">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="mt-8 flex gap-4">
        <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-md hover:bg-blue-700 shadow-md transition">
            💾 Save All Settings
        </button>
        <a href="../contact.php" target="_blank" class="bg-gray-200 text-gray-700 font-bold py-3 px-8 rounded-md hover:bg-gray-300 shadow-md transition inline-block">
            👁️ Preview Contact Page
        </a>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
