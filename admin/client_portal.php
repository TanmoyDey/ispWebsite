<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$success = '';
$error = '';

// Handle Settings Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_settings'])) {
    try {
        $hero_bg_path = null;
        
        // Handle hero background upload
        $stmt = $pdo->query("SELECT hero_bg_path FROM client_portal_settings WHERE id=1");
        $current = $stmt->fetch();
        $hero_bg_path = $current['hero_bg_path'] ?? null;
        
        if (isset($_FILES['hero_bg']) && $_FILES['hero_bg']['error'] == 0) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileName = 'client_portal_hero_' . time() . '_' . basename($_FILES['hero_bg']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['hero_bg']['tmp_name'], $targetPath)) {
                $hero_bg_path = 'uploads/' . $fileName;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE client_portal_settings SET 
            hero_title = ?, hero_subtitle = ?, hero_bg_path = ?,
            portal_card_title = ?, portal_card_description = ?,
            registration_url = ?, login_url = ?, payment_url = ?, support_url = ?,
            show_statistics = ?, total_users_display = ?, 
            active_connections_display = ?, support_response_time = ?
            WHERE id = 1");
        
        $stmt->execute([
            $_POST['hero_title'], $_POST['hero_subtitle'], $hero_bg_path,
            $_POST['portal_card_title'], $_POST['portal_card_description'],
            $_POST['registration_url'], $_POST['login_url'], 
            $_POST['payment_url'], $_POST['support_url'],
            isset($_POST['show_statistics']) ? 1 : 0,
            $_POST['total_users_display'], $_POST['active_connections_display'],
            $_POST['support_response_time']
        ]);
        
        $success = "Settings updated successfully!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Feature Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_feature'])) {
    try {
        if (!empty($_POST['feature_id'])) {
            // Update
            $stmt = $pdo->prepare("UPDATE client_portal_features SET icon=?, title=?, description=?, display_order=?, is_active=? WHERE id=?");
            $stmt->execute([
                $_POST['feature_icon'], $_POST['feature_title'], $_POST['feature_description'],
                $_POST['feature_order'], isset($_POST['feature_active']) ? 1 : 0, $_POST['feature_id']
            ]);
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO client_portal_features (icon, title, description, display_order, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['feature_icon'], $_POST['feature_title'], $_POST['feature_description'],
                $_POST['feature_order'], isset($_POST['feature_active']) ? 1 : 0
            ]);
        }
        $success = "Feature saved successfully!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle FAQ Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_faq'])) {
    try {
        if (!empty($_POST['faq_id'])) {
            // Update
            $stmt = $pdo->prepare("UPDATE client_portal_faqs SET question=?, answer=?, display_order=?, is_active=? WHERE id=?");
            $stmt->execute([
                $_POST['faq_question'], $_POST['faq_answer'], $_POST['faq_order'],
                isset($_POST['faq_active']) ? 1 : 0, $_POST['faq_id']
            ]);
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO client_portal_faqs (question, answer, display_order, is_active) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $_POST['faq_question'], $_POST['faq_answer'], $_POST['faq_order'],
                isset($_POST['faq_active']) ? 1 : 0
            ]);
        }
        $success = "FAQ saved successfully!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Delete
if (isset($_GET['delete_feature'])) {
    $pdo->prepare("DELETE FROM client_portal_features WHERE id=?")->execute([$_GET['delete_feature']]);
    $success = "Feature deleted!";
}
if (isset($_GET['delete_faq'])) {
    $pdo->prepare("DELETE FROM client_portal_faqs WHERE id=?")->execute([$_GET['delete_faq']]);
    $success = "FAQ deleted!";
}

// Fetch data
$stmt = $pdo->query("SELECT * FROM client_portal_settings WHERE id=1");
$portal = $stmt->fetch();

$features = $pdo->query("SELECT * FROM client_portal_features ORDER BY display_order ASC")->fetchAll();
$faqs = $pdo->query("SELECT * FROM client_portal_faqs ORDER BY display_order ASC")->fetchAll();

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Client Portal Management</h2>
    <p class="text-sm text-gray-500">Manage client portal page content and settings</p>
</div>

<?php if ($success): ?>
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6"><?php echo $error; ?></div>
<?php endif; ?>

<!-- Tabs -->
<div class="mb-6 border-b border-gray-200">
    <nav class="-mb-px flex gap-4">
        <button onclick="showTab('settings')" id="tab-settings" class="tab-btn active py-2 px-4 border-b-2 border-blue-500 font-semibold text-blue-600">Settings</button>
        <button onclick="showTab('features')" id="tab-features" class="tab-btn py-2 px-4 border-b-2 border-transparent font-semibold text-gray-600 hover:text-blue-600">Features</button>
        <button onclick="showTab('faqs')" id="tab-faqs" class="tab-btn py-2 px-4 border-b-2 border-transparent font-semibold text-gray-600 hover:text-blue-600">FAQs</button>
    </nav>
</div>

<!-- Settings Tab -->
<div id="content-settings" class="tab-content">
    <form method="POST" enctype="multipart/form-data">
        <div class="grid xl:grid-cols-2 gap-6">
            <!-- Hero Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-blue-900">🎨 Hero Section</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Hero Title</label>
                        <input type="text" name="hero_title" value="<?php echo htmlspecialchars($portal['hero_title']); ?>" required class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Hero Subtitle</label>
                        <textarea name="hero_subtitle" rows="2" class="w-full p-2.5 border rounded-md"><?php echo htmlspecialchars($portal['hero_subtitle']); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Hero Background Image</label>
                        <?php if (!empty($portal['hero_bg_path'])): ?>
                        <img src="../<?php echo htmlspecialchars($portal['hero_bg_path']); ?>" class="h-24 rounded mb-2">
                        <?php endif; ?>
                        <input type="file" name="hero_bg" accept="image/*" class="w-full text-sm">
                    </div>
                </div>
            </div>

            <!-- Portal Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-blue-900">📋 Portal Card</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Card Title</label>
                        <input type="text" name="portal_card_title" value="<?php echo htmlspecialchars($portal['portal_card_title']); ?>" required class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Card Description</label>
                        <textarea name="portal_card_description" rows="3" class="w-full p-2.5 border rounded-md"><?php echo htmlspecialchars($portal['portal_card_description']); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Portal URLs -->
            <div class="bg-white rounded-lg shadow-md p-6 xl:col-span-2">
                <h3 class="text-lg font-bold mb-4 text-blue-900">🔗 Portal URLs</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Registration URL</label>
                        <input type="url" name="registration_url" value="<?php echo htmlspecialchars($portal['registration_url']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Login URL</label>
                        <input type="url" name="login_url" value="<?php echo htmlspecialchars($portal['login_url']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Payment URL</label>
                        <input type="url" name="payment_url" value="<?php echo htmlspecialchars($portal['payment_url']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Support URL</label>
                        <input type="url" name="support_url" value="<?php echo htmlspecialchars($portal['support_url']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow-md p-6 xl:col-span-2">
                <h3 class="text-lg font-bold mb-4 text-blue-900">📊 Statistics</h3>
                <div class="grid md:grid-cols-4 gap-4">
                    <div>
                        <label class="flex items-center gap-2 mb-3">
                            <input type="checkbox" name="show_statistics" <?php echo $portal['show_statistics'] ? 'checked' : ''; ?> class="rounded">
                            <span class="text-sm font-medium">Show Statistics</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Total Users</label>
                        <input type="number" name="total_users_display" value="<?php echo $portal['total_users_display']; ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Active Connections</label>
                        <input type="number" name="active_connections_display" value="<?php echo $portal['active_connections_display']; ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Response Time</label>
                        <input type="text" name="support_response_time" value="<?php echo htmlspecialchars($portal['support_response_time']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <button type="submit" name="update_settings" class="bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700 font-bold">💾 Save Settings</button>
            <a href="../cc.php" target="_blank" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-md hover:bg-gray-300 font-bold inline-block">👁️ Preview</a>
        </div>
    </form>
</div>

<!-- Features Tab -->
<div id="content-features" class="tab-content hidden">
    <button onclick="showFeatureForm()" class="bg-blue-600 text-white px-6 py-3 rounded-md mb-6 font-bold">+ Add Feature</button>
    
    <!-- Feature Form (Hidden by default) -->
    <div id="feature-form" class="hidden bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-bold mb-4">Add/Edit Feature</h3>
        <form method="POST">
            <input type="hidden" name="feature_id" id="feature_id">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Icon (Emoji)</label>
                    <input type="text" name="feature_icon" id="feature_icon" required class="w-full p-2.5 border rounded-md text-2xl text-center">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Display Order</label>
                    <input type="number" name="feature_order" id="feature_order" value="0" class="w-full p-2.5 border rounded-md">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <input type="text" name="feature_title" id="feature_title" required class="w-full p-2.5 border rounded-md">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="feature_description" id="feature_description" rows="3" class="w-full p-2.5 border rounded-md"></textarea>
                </div>
                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="feature_active" id="feature_active" checked class="rounded">
                        <span class="text-sm font-medium">Active</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit" name="save_feature" class="bg-green-600 text-white px-6 py-2 rounded-md font-bold">Save</button>
                <button type="button" onclick="hideFeatureForm()" class="bg-gray-300 px-6 py-2 rounded-md">Cancel</button>
            </div>
        </form>
    </div>
    
    <!-- Features List -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($features as $feature): ?>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-start mb-2">
                <span class="text-3xl"><?php echo $feature['icon']; ?></span>
                <span class="text-xs <?php echo $feature['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?> px-2 py-1 rounded">
                    <?php echo $feature['is_active'] ? 'Active' : 'Inactive'; ?>
                </span>
            </div>
            <h4 class="font-bold mb-1"><?php echo htmlspecialchars($feature['title']); ?></h4>
            <p class="text-sm text-gray-600 mb-3"><?php echo htmlspecialchars($feature['description']); ?></p>
            <div class="flex gap-2">
                <button onclick='editFeature(<?php echo json_encode($feature); ?>)' class="text-blue-600 text-sm font-semibold">Edit</button>
                <a href="?delete_feature=<?php echo $feature['id']; ?>" onclick="return confirm('Delete this feature?')" class="text-red-600 text-sm font-semibold">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- FAQs Tab -->
<div id="content-faqs" class="tab-content hidden">
    <button onclick="showFaqForm()" class="bg-blue-600 text-white px-6 py-3 rounded-md mb-6 font-bold">+ Add FAQ</button>
    
    <!-- FAQ Form -->
    <div id="faq-form" class="hidden bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-bold mb-4">Add/Edit FAQ</h3>
        <form method="POST">
            <input type="hidden" name="faq_id" id="faq_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Question</label>
                    <input type="text" name="faq_question" id="faq_question" required class="w-full p-2.5 border rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Answer</label>
                    <textarea name="faq_answer" id="faq_answer" rows="4" required class="w-full p-2.5 border rounded-md"></textarea>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Display Order</label>
                        <input type="number" name="faq_order" id="faq_order" value="0" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="flex items-center gap-2 mt-6">
                            <input type="checkbox" name="faq_active" id="faq_active" checked class="rounded">
                            <span class="text-sm font-medium">Active</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit" name="save_faq" class="bg-green-600 text-white px-6 py-2 rounded-md font-bold">Save</button>
                <button type="button" onclick="hideFaqForm()" class="bg-gray-300 px-6 py-2 rounded-md">Cancel</button>
            </div>
        </form>
    </div>
    
    <!-- FAQs List -->
    <div class="space-y-3">
        <?php foreach ($faqs as $faq): ?>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <h4 class="font-bold"><?php echo htmlspecialchars($faq['question']); ?></h4>
                        <span class="text-xs <?php echo $faq['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?> px-2 py-1 rounded">
                            <?php echo $faq['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </div>
                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars($faq['answer']); ?></p>
                </div>
                <div class="flex gap-2 ml-4">
                    <button onclick='editFaq(<?php echo json_encode($faq); ?>)' class="text-blue-600 text-sm font-semibold">Edit</button>
                    <a href="?delete_faq=<?php echo $faq['id']; ?>" onclick="return confirm('Delete this FAQ?')" class="text-red-600 text-sm font-semibold">Delete</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Tab switching
function showTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(el => {
        el.classList.remove('active', 'border-blue-500', 'text-blue-600');
        el.classList.add('border-transparent', 'text-gray-600');
    });
    document.getElementById('content-' + tab).classList.remove('hidden');
    document.getElementById('tab-' + tab).classList.add('active', 'border-blue-500', 'text-blue-600');
}

// Feature functions
function showFeatureForm() {
    document.getElementById('feature-form').classList.remove('hidden');
    document.getElementById('feature_id').value = '';
    document.getElementById('feature_icon').value = '';
    document.getElementById('feature_title').value = '';
    document.getElementById('feature_description').value = '';
    document.getElementById('feature_order').value = '0';
    document.getElementById('feature_active').checked = true;
}
function hideFeatureForm() {
    document.getElementById('feature-form').classList.add('hidden');
}
function editFeature(feature) {
    showFeatureForm();
    document.getElementById('feature_id').value = feature.id;
    document.getElementById('feature_icon').value = feature.icon;
    document.getElementById('feature_title').value = feature.title;
    document.getElementById('feature_description').value = feature.description;
    document.getElementById('feature_order').value = feature.display_order;
    document.getElementById('feature_active').checked = feature.is_active == 1;
}

// FAQ functions
function showFaqForm() {
    document.getElementById('faq-form').classList.remove('hidden');
    document.getElementById('faq_id').value = '';
    document.getElementById('faq_question').value = '';
    document.getElementById('faq_answer').value = '';
    document.getElementById('faq_order').value = '0';
    document.getElementById('faq_active').checked = true;
}
function hideFaqForm() {
    document.getElementById('faq-form').classList.add('hidden');
}
function editFaq(faq) {
    showFaqForm();
    document.getElementById('faq_id').value = faq.id;
    document.getElementById('faq_question').value = faq.question;
    document.getElementById('faq_answer').value = faq.answer;
    document.getElementById('faq_order').value = faq.display_order;
    document.getElementById('faq_active').checked = faq.is_active == 1;
}
</script>

<?php require_once 'includes/footer.php'; ?>
