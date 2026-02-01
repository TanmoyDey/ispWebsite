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
        $stmt = $pdo->prepare("UPDATE payment_settings SET 
            hero_title = ?, hero_subtitle = ?, instructions_title = ?,
            support_title = ?, support_description = ?, support_phone = ?,
            online_banking_title = ?, online_banking_description = ?, online_banking_url = ?
            WHERE id = 1");
        
        $stmt->execute([
            $_POST['hero_title'], $_POST['hero_subtitle'], $_POST['instructions_title'],
            $_POST['support_title'], $_POST['support_description'], $_POST['support_phone'],
            $_POST['online_banking_title'], $_POST['online_banking_description'], $_POST['online_banking_url']
        ]);
        
        $success = "Settings updated successfully!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Payment Method Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_method'])) {
    try {
        $icon_image_path = null;
        
        // Handle File Upload
        if (isset($_FILES['method_image']) && $_FILES['method_image']['error'] == 0) {
            $uploadDir = '../uploads/payment_icons/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileName = time() . '_' . basename($_FILES['method_image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['method_image']['tmp_name'], $targetPath)) {
                $icon_image_path = 'uploads/payment_icons/' . $fileName;
            }
        }
        
        // Determine what to save based on selection
        $icon_type = $_POST['icon_type'] ?? 'emoji';
        $method_icon = $_POST['method_icon'] ?? '💸';
        
        // If updating, retrieve existing values to handle image preservation
        if (!empty($_POST['method_id'])) {
             // Retrieve existing record to check if we need to keep old image
             $stmt = $pdo->prepare("SELECT icon_image_path FROM payment_methods WHERE id=?");
             $stmt->execute([$_POST['method_id']]);
             $existing = $stmt->fetch();
             
             if ($icon_type == 'upload' && !$icon_image_path && $existing && $existing['icon_image_path']) {
                 // Keep existing image if no new one uploaded but mode is upload
                 $icon_image_path = $existing['icon_image_path'];
             } elseif ($icon_type == 'emoji') {
                 // If switching to emoji, clear image path
                 $icon_image_path = null;
             }
        }

        if (!empty($_POST['method_id'])) {
            $stmt = $pdo->prepare("UPDATE payment_methods SET name=?, icon=?, icon_image_path=?, color=?, description=?, payment_url=?, display_order=?, is_active=? WHERE id=?");
            $stmt->execute([
                $_POST['method_name'], $method_icon, $icon_image_path, $_POST['method_color'],
                $_POST['method_description'], $_POST['method_url'], $_POST['method_order'],
                isset($_POST['method_active']) ? 1 : 0, $_POST['method_id']
            ]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO payment_methods (name, icon, icon_image_path, color, description, payment_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['method_name'], $method_icon, $icon_image_path, $_POST['method_color'],
                $_POST['method_description'], $_POST['method_url'], $_POST['method_order'],
                isset($_POST['method_active']) ? 1 : 0
            ]);
        }
        $success = "Payment method saved!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Instruction Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_instruction'])) {
    try {
        if (!empty($_POST['instruction_id'])) {
            $stmt = $pdo->prepare("UPDATE payment_instructions SET step_number=?, title=?, description=?, is_active=? WHERE id=?");
            $stmt->execute([
                $_POST['instruction_step'], $_POST['instruction_title'], $_POST['instruction_description'],
                isset($_POST['instruction_active']) ? 1 : 0, $_POST['instruction_id']
            ]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO payment_instructions (step_number, title, description, is_active) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $_POST['instruction_step'], $_POST['instruction_title'], $_POST['instruction_description'],
                isset($_POST['instruction_active']) ? 1 : 0
            ]);
        }
        $success = "Instruction saved!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Delete
if (isset($_GET['delete_method'])) {
    $pdo->prepare("DELETE FROM payment_methods WHERE id=?")->execute([$_GET['delete_method']]);
    $success = "Method deleted!";
}
if (isset($_GET['delete_instruction'])) {
    $pdo->prepare("DELETE FROM payment_instructions WHERE id=?")->execute([$_GET['delete_instruction']]);
    $success = "Instruction deleted!";
}

// Fetch data
$stmt = $pdo->query("SELECT * FROM payment_settings WHERE id=1");
$payment = $stmt->fetch();

$methods = $pdo->query("SELECT * FROM payment_methods ORDER BY display_order ASC")->fetchAll();
$instructions = $pdo->query("SELECT * FROM payment_instructions ORDER BY step_number ASC")->fetchAll();

require_once 'includes/header.php';
?>

<style>
    .emoji-btn {
        font-size: 1.5rem;
        padding: 0.5rem;
        border-radius: 0.375rem;
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.2s;
    }
    .emoji-btn:hover {
        background-color: #f3e8ff;
        border-color: #a855f7;
        transform: scale(1.15);
        box-shadow: 0 4px 6px rgba(168, 85, 247, 0.2);
    }
</style>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Payment Page Management</h2>
    <p class="text-sm text-gray-500">Manage payment page content, methods, and instructions</p>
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
        <button onclick="showTab('methods')" id="tab-methods" class="tab-btn py-2 px-4 border-b-2 border-transparent font-semibold text-gray-600 hover:text-blue-600">Payment Methods</button>
        <button onclick="showTab('instructions')" id="tab-instructions" class="tab-btn py-2 px-4 border-b-2 border-transparent font-semibold text-gray-600 hover:text-blue-600">Instructions</button>
    </nav>
</div>

<!-- Settings Tab -->
<div id="content-settings" class="tab-content">
    <form method="POST">
        <div class="grid xl:grid-cols-2 gap-6">
            <!-- Hero Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-blue-900">🎨 Hero Section</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Hero Title</label>
                        <input type="text" name="hero_title" value="<?php echo htmlspecialchars($payment['hero_title']); ?>" required class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Hero Subtitle</label>
                        <textarea name="hero_subtitle" rows="2" class="w-full p-2.5 border rounded-md"><?php echo htmlspecialchars($payment['hero_subtitle']); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Online Banking -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-blue-900">🏦 Online Banking</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Title</label>
                        <input type="text" name="online_banking_title" value="<?php echo htmlspecialchars($payment['online_banking_title']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Description</label>
                        <textarea name="online_banking_description" rows="2" class="w-full p-2.5 border rounded-md"><?php echo htmlspecialchars($payment['online_banking_description']); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">URL</label>
                        <input type="url" name="online_banking_url" value="<?php echo htmlspecialchars($payment['online_banking_url']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                </div>
            </div>

            <!-- Instructions Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-blue-900">📝 Instructions</h3>
                <div>
                    <label class="block text-sm font-medium mb-1">Section Title</label>
                    <input type="text" name="instructions_title" value="<?php echo htmlspecialchars($payment['instructions_title']); ?>" class="w-full p-2.5 border rounded-md">
                </div>
            </div>

            <!-- Support Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-blue-900">💬 Support</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Title</label>
                        <input type="text" name="support_title" value="<?php echo htmlspecialchars($payment['support_title']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Description</label>
                        <textarea name="support_description" rows="2" class="w-full p-2.5 border rounded-md"><?php echo htmlspecialchars($payment['support_description']); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Support Phone</label>
                        <input type="text" name="support_phone" value="<?php echo htmlspecialchars($payment['support_phone']); ?>" class="w-full p-2.5 border rounded-md">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <button type="submit" name="update_settings" class="bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700 font-bold">💾 Save Settings</button>
            <a href="../payment.php" target="_blank" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-md hover:bg-gray-300 font-bold inline-block">👁️ Preview</a>
        </div>
    </form>
</div>

<!-- Payment Methods Tab -->
<div id="content-methods" class="tab-content hidden">
    <button onclick="showMethodForm()" class="bg-blue-600 text-white px-6 py-3 rounded-md mb-6 font-bold">+ Add Payment Method</button>
    
    <!-- Method Form -->
    <div id="method-form" class="hidden bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-bold mb-4">Add/Edit Payment Method</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="method_id" id="method_id">
            <input type="hidden" id="current_image_path">
            
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="method_name" id="method_name" required class="w-full p-2.5 border rounded-md">
                </div>
                
                <!-- Icon Selection Type -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Icon Type</label>
                    <div class="flex gap-4 mb-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="icon_type" value="emoji" onclick="toggleIconType('emoji')" checked class="text-blue-600">
                            <span>Emoji Item</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="icon_type" value="upload" onclick="toggleIconType('upload')" class="text-blue-600">
                            <span>Upload Image</span>
                        </label>
                    </div>
                </div>
                
                <!-- Emoji Picker Section -->
                <div id="emoji-section" class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Choose Emoji</label>
                    <div class="flex gap-2">
                        <input type="text" name="method_icon" id="method_icon" value="💸" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border text-center text-2xl" readonly>
                        <button type="button" onclick="toggleEmojiPicker()" class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white px-4 py-2 rounded-md font-semibold shadow-md">
                            😀 Pick Emoji
                        </button>
                    </div>
                    
                    <!-- Emoji Picker Modal -->
                    <div id="emojiPicker" class="hidden mt-3 bg-white border-2 border-purple-200 rounded-lg shadow-2xl p-4 max-h-60 overflow-y-auto w-full md:w-96 z-10 relative">
                        <div class="grid grid-cols-8 gap-2">
                            <!-- Popular -->
                            <button type="button" class="emoji-btn" onclick="selectEmoji('💸')">💸</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('💰')">💰</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('💳')">💳</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('🚀')">🚀</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('🏦')">🏦</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('📱')">📱</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('⚡')">⚡</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('🌐')">🌐</button>
                            <!-- More -->
                            <button type="button" class="emoji-btn" onclick="selectEmoji('🔥')">🔥</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('⭐')">⭐</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('✅')">✅</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('💎')">💎</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('🎁')">🎁</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('📢')">📢</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('📞')">📞</button>
                            <button type="button" class="emoji-btn" onclick="selectEmoji('🛒')">🛒</button>
                        </div>
                    </div>
                </div>
                
                <!-- Upload Section -->
                <div id="upload-section" class="md:col-span-2 hidden">
                    <label class="block text-sm font-medium mb-1">Upload Icon Image</label>
                    <div id="current-image-preview" class="mb-2 hidden">
                        <img src="" id="preview-img" class="h-16 w-16 object-contain border rounded p-1">
                        <p class="text-xs text-gray-500 mt-1">Current Icon</p>
                    </div>
                    <input type="file" name="method_image" accept="image/*" class="w-full p-2 border rounded-md text-sm">
                    <p class="text-xs text-gray-500 mt-1">Recommended size: 64x64px PNG/SVG</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Color Theme</label>
                    <select name="method_color" id="method_color" class="w-full p-2.5 border rounded-md">
                        <option value="pink">Pink (bKash)</option>
                        <option value="orange">Orange (Nagad)</option>
                        <option value="purple">Purple (Rocket)</option>
                        <option value="green">Green (Generic)</option>
                        <option value="blue">Blue (Generic)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Display Order</label>
                    <input type="number" name="method_order" id="method_order" value="0" class="w-full p-2.5 border rounded-md">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <input type="text" name="method_description" id="method_description" class="w-full p-2.5 border rounded-md">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Payment URL</label>
                    <input type="url" name="method_url" id="method_url" class="w-full p-2.5 border rounded-md">
                </div>
                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="method_active" id="method_active" checked class="rounded">
                        <span class="text-sm font-medium">Active</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit" name="save_method" class="bg-green-600 text-white px-6 py-2 rounded-md font-bold">Save</button>
                <button type="button" onclick="hideMethodForm()" class="bg-gray-300 px-6 py-2 rounded-md">Cancel</button>
            </div>
        </form>
    </div>
    
    <!-- Methods List -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($methods as $method): ?>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-start mb-2">
                <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full text-2xl">
                    <?php if (!empty($method['icon_image_path'])): ?>
                        <img src="../<?php echo htmlspecialchars($method['icon_image_path']); ?>" class="w-8 h-8 object-contain">
                    <?php else: ?>
                        <span><?php echo $method['icon']; ?></span>
                    <?php endif; ?>
                </div>
                <span class="text-xs <?php echo $method['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?> px-2 py-1 rounded">
                    <?php echo $method['is_active'] ? 'Active' : 'Inactive'; ?>
                </span>
            </div>
            <h4 class="font-bold mb-1"><?php echo htmlspecialchars($method['name']); ?></h4>
            <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars($method['description']); ?></p>
            <p class="text-xs text-gray-500 mb-3">Color: <span class="capitalize"><?php echo $method['color']; ?></span></p>
            <div class="flex gap-2">
                <button onclick='editMethod(<?php echo json_encode($method); ?>)' class="text-blue-600 text-sm font-semibold">Edit</button>
                <a href="?delete_method=<?php echo $method['id']; ?>" onclick="return confirm('Delete this method?')" class="text-red-600 text-sm font-semibold">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Instructions Tab -->
<div id="content-instructions" class="tab-content hidden">
    <button onclick="showInstructionForm()" class="bg-blue-600 text-white px-6 py-3 rounded-md mb-6 font-bold">+ Add Instruction</button>
    
    <!-- Instruction Form -->
    <div id="instruction-form" class="hidden bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-bold mb-4">Add/Edit Instruction</h3>
        <form method="POST">
            <input type="hidden" name="instruction_id" id="instruction_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Step Number</label>
                    <input type="number" name="instruction_step" id="instruction_step" required class="w-full p-2.5 border rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <input type="text" name="instruction_title" id="instruction_title" required class="w-full p-2.5 border rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="instruction_description" id="instruction_description" rows="3" class="w-full p-2.5 border rounded-md"></textarea>
                </div>
                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="instruction_active" id="instruction_active" checked class="rounded">
                        <span class="text-sm font-medium">Active</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit" name="save_instruction" class="bg-green-600 text-white px-6 py-2 rounded-md font-bold">Save</button>
                <button type="button" onclick="hideInstructionForm()" class="bg-gray-300 px-6 py-2 rounded-md">Cancel</button>
            </div>
        </form>
    </div>
    
    <!-- Instructions List -->
    <div class="space-y-3">
        <?php foreach ($instructions as $instruction): ?>
        <div class="bg-white p-4 rounded-lg shadow flex items-start gap-4">
            <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                <?php echo $instruction['step_number']; ?>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <h4 class="font-bold"><?php echo htmlspecialchars($instruction['title']); ?></h4>
                    <span class="text-xs <?php echo $instruction['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?> px-2 py-1 rounded">
                        <?php echo $instruction['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>
                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($instruction['description']); ?></p>
            </div>
            <div class="flex gap-2">
                <button onclick='editInstruction(<?php echo json_encode($instruction); ?>)' class="text-blue-600 text-sm font-semibold">Edit</button>
                <a href="?delete_instruction=<?php echo $instruction['id']; ?>" onclick="return confirm('Delete this instruction?')" class="text-red-600 text-sm font-semibold">Delete</a>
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

// Icon Type Toggle
function toggleIconType(type) {
    if (type === 'emoji') {
        document.getElementById('emoji-section').classList.remove('hidden');
        document.getElementById('upload-section').classList.add('hidden');
    } else {
        document.getElementById('emoji-section').classList.add('hidden');
        document.getElementById('upload-section').classList.remove('hidden');
    }
}

// Emoji Functions
function toggleEmojiPicker() {
    document.getElementById('emojiPicker').classList.toggle('hidden');
}
function selectEmoji(emoji) {
    document.getElementById('method_icon').value = emoji;
    document.getElementById('emojiPicker').classList.add('hidden');
}

// Method functions
function showMethodForm() {
    document.getElementById('method-form').classList.remove('hidden');
    document.getElementById('method_id').value = '';
    document.getElementById('method_name').value = '';
    document.getElementById('method_icon').value = '💸';
    document.getElementById('method_color').value = 'pink';
    document.getElementById('method_description').value = '';
    document.getElementById('method_url').value = '';
    document.getElementById('method_order').value = '0';
    document.getElementById('method_active').checked = true;
    
    // Reset icon type default
    document.querySelectorAll('input[name="icon_type"][value="emoji"]')[0].checked = true;
    toggleIconType('emoji');
    document.getElementById('current-image-preview').classList.add('hidden');
}
function hideMethodForm() {
    document.getElementById('method-form').classList.add('hidden');
}
function editMethod(method) {
    showMethodForm();
    document.getElementById('method_id').value = method.id;
    document.getElementById('method_name').value = method.name;
    document.getElementById('method_icon').value = method.icon;
    document.getElementById('method_color').value = method.color;
    document.getElementById('method_description').value = method.description;
    document.getElementById('method_url').value = method.payment_url;
    document.getElementById('method_order').value = method.display_order;
    document.getElementById('method_active').checked = method.is_active == 1;
    
    // Set Icon State
    if (method.icon_image_path) {
        document.querySelectorAll('input[name="icon_type"][value="upload"]')[0].checked = true;
        toggleIconType('upload');
        document.getElementById('current-image-preview').classList.remove('hidden');
        document.getElementById('preview-img').src = '../' + method.icon_image_path;
    } else {
        document.querySelectorAll('input[name="icon_type"][value="emoji"]')[0].checked = true;
        toggleIconType('emoji');
        document.getElementById('current-image-preview').classList.add('hidden');
    }
}

// Instruction functions
function showInstructionForm() {
    document.getElementById('instruction-form').classList.remove('hidden');
    document.getElementById('instruction_id').value = '';
    document.getElementById('instruction_step').value = '';
    document.getElementById('instruction_title').value = '';
    document.getElementById('instruction_description').value = '';
    document.getElementById('instruction_active').checked = true;
}
function hideInstructionForm() {
    document.getElementById('instruction-form').classList.add('hidden');
}
function editInstruction(instruction) {
    showInstructionForm();
    document.getElementById('instruction_id').value = instruction.id;
    document.getElementById('instruction_step').value = instruction.step_number;
    document.getElementById('instruction_title').value = instruction.title;
    document.getElementById('instruction_description').value = instruction.description;
    document.getElementById('instruction_active').checked = instruction.is_active == 1;
}

// Close emoji picker when clicking outside
document.addEventListener('click', function(event) {
    const picker = document.getElementById('emojiPicker');
    const iconInput = document.getElementById('method_icon');
    // Using a more generalized check for the button click
    const isButton = event.target.closest('button') && event.target.closest('button').innerText.includes('Pick Emoji');
    
    if (picker && !picker.classList.contains('hidden')) {
        if (!picker.contains(event.target) && event.target !== iconInput && !isButton) {
            picker.classList.add('hidden');
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
