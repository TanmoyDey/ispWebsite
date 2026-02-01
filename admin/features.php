<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM features WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: features.php");
    exit();
}

// Handle Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];
    $display_order = $_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("UPDATE features SET title=?, description=?, icon=?, display_order=?, is_active=? WHERE id=?");
        $stmt->execute([$title, $description, $icon, $display_order, $is_active, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO features (title, description, icon, display_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $icon, $display_order, $is_active]);
    }
    header("Location: features.php");
    exit();
}

// Fetch feature for editing
$editFeature = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM features WHERE id = ?");
    $stmt->execute([$id]);
    $editFeature = $stmt->fetch();
}

// Fetch all features
$stmt = $pdo->query("SELECT * FROM features ORDER BY display_order ASC");
$features = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Features</h2>
        <p class="text-sm text-gray-500">Manage 'Why Choose Us' section</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    
    <!-- Left Column: Form -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editFeature ? 'Edit Feature' : 'Add New Feature'; ?></h3>
            </div>
            <div class="p-6">
                <form action="features.php" method="POST">
                    <?php if ($editFeature): ?>
                        <input type="hidden" name="id" value="<?php echo $editFeature['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" value="<?php echo $editFeature ? htmlspecialchars($editFeature['title']) : ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description (Short)</label>
                        <input type="text" name="description" value="<?php echo $editFeature ? htmlspecialchars($editFeature['description']) : ''; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Emoji)</label>
                        <div class="flex gap-2">
                            <input type="text" name="icon" id="iconInput" value="<?php echo $editFeature ? htmlspecialchars($editFeature['icon']) : '✅'; ?>" required class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border text-center text-2xl" readonly>
                            <button type="button" onclick="toggleEmojiPicker()" class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white px-4 py-2 rounded-md font-semibold shadow-md transition transform hover:scale-105">
                                😀 Pick
                            </button>
                        </div>
                        
                        <!-- Emoji Picker Modal -->
                        <div id="emojiPicker" class="hidden mt-3 bg-white border-2 border-purple-200 rounded-lg shadow-2xl p-4 max-h-96 overflow-y-auto">
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <h4 class="font-bold text-gray-700 text-sm">Choose an Emoji</h4>
                            </div>
                            
                            <!-- Popular -->
                            <div class="mb-4">
                                <h5 class="text-xs font-semibold text-purple-600 mb-2">⭐ Popular</h5>
                                <div class="grid grid-cols-8 gap-2">
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('✅')">✅</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🚀')">🚀</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💡')">💡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⚡')">⚡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🌐')">🌐</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📡')">📡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💰')">💰</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎯')">🎯</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⭐')">⭐</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔥')">🔥</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💎')">💎</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏆')">🏆</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎉')">🎉</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('✨')">✨</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎁')">🎁</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('❤️')">❤️</button>
                                </div>
                            </div>
                            
                            <!-- Technology & Internet -->
                            <div class="mb-4">
                                <h5 class="text-xs font-semibold text-blue-600 mb-2">💻 Technology & Internet</h5>
                                <div class="grid grid-cols-8 gap-2">
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💻')">💻</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🖥️')">🖥️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📱')">📱</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⌨️')">⌨️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🖱️')">🖱️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🌐')">🌐</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📡')">📡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🛰️')">🛰️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📶')">📶</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📳')">📳</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📲')">📲</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('☎️')">☎️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📞')">📞</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔌')">🔌</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔋')">🔋</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💾')">💾</button>
                                </div>
                            </div>
                            
                            <!-- Symbols & Marks -->
                            <div class="mb-4">
                                <h5 class="text-xs font-semibold text-green-600 mb-2">✓ Symbols & Marks</h5>
                                <div class="grid grid-cols-8 gap-2">
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('✅')">✅</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('✔️')">✔️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('☑️')">☑️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('✓')">✓</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⭐')">⭐</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🌟')">🌟</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💫')">💫</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('✨')">✨</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⚡')">⚡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔥')">🔥</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💥')">💥</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎯')">🎯</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎪')">🎪</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎨')">🎨</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('❤️')">❤️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💙')">💙</button>
                                </div>
                            </div>
                            
                            <!-- Money & Business -->
                            <div class="mb-4">
                                <h5 class="text-xs font-semibold text-yellow-600 mb-2">💰 Money & Business</h5>
                                <div class="grid grid-cols-8 gap-2">
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💰')">💰</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💵')">💵</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💳')">💳</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💎')">💎</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📊')">📊</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📈')">📈</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('📉')">📉</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💹')">💹</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💼')">💼</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏢')">🏢</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏦')">🏦</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏪')">🏪</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏬')">🏬</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏭')">🏭</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏗️')">🏗️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🛠️')">🛠️</button>
                                </div>
                            </div>
                            
                            <!-- Objects & Tools -->
                            <div class="mb-4">
                                <h5 class="text-xs font-semibold text-red-600 mb-2">🔧 Objects & Tools</h5>
                                <div class="grid grid-cols-8 gap-2">
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔧')">🔧</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔨')">🔨</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⚙️')">⚙️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🛠️')">🛠️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('⚡')">⚡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔌')">🔌</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💡')">💡</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔦')">🔦</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🕯️')">🕯️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔑')">🔑</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🗝️')">🗝️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔒')">🔒</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔓')">🔓</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🔐')">🔐</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🛡️')">🛡️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎁')">🎁</button>
                                </div>
                            </div>
                            
                            <!-- Celebrations -->
                            <div class="mb-2">
                                <h5 class="text-xs font-semibold text-pink-600 mb-2">🎉 Celebrations</h5>
                                <div class="grid grid-cols-8 gap-2">
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎉')">🎉</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎊')">🎊</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎈')">🎈</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎆')">🎆</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎇')">🎇</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏆')">🏆</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🥇')">🥇</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🥈')">🥈</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🥉')">🥉</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🏅')">🏅</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎖️')">🎖️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎗️')">🎗️</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('👑')">👑</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('💝')">💝</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎀')">🎀</button>
                                    <button type="button" class="emoji-btn" onclick="selectEmoji('🎁')">🎁</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-1/2 pr-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <input type="number" name="display_order" value="<?php echo $editFeature ? $editFeature['display_order'] : '0'; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                        <div class="flex items-center pt-6 pl-2">
                            <input type="checkbox" name="is_active" id="is_active" <?php echo ($editFeature && $editFeature['is_active']) || !$editFeature ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2.5 rounded-md hover:bg-blue-700 shadow-sm transition">
                            <?php echo $editFeature ? 'Update' : 'Add'; ?>
                        </button>
                        <?php if ($editFeature): ?>
                            <a href="features.php" class="flex-1 bg-gray-200 text-gray-700 font-bold py-2.5 rounded-md hover:bg-gray-300 shadow-sm transition text-center">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: List -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">All Features</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($features); ?> Total</span>
            </div>
            
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($features as $feature): ?>
                    <div class="border rounded-lg p-4 transition hover:shadow-md <?php echo $feature['is_active'] ? 'bg-white border-gray-200' : 'bg-gray-50 border-gray-200 opacity-75'; ?>">
                        <div class="flex justify-between items-start mb-2">
                            <div class="h-10 w-10 bg-purple-50 rounded-lg flex items-center justify-center text-xl shadow-sm text-purple-600">
                                <?php echo $feature['icon']; ?>
                            </div>
                            <div class="flex space-x-1">
                                <a href="?edit=<?php echo $feature['id']; ?>" class="text-gray-400 hover:text-blue-600 p-1">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <a href="?delete=<?php echo $feature['id']; ?>" onclick="return confirm('Delete this feature?')" class="text-gray-400 hover:text-red-600 p-1">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </div>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($feature['title']); ?></h4>
                        <?php if($feature['description']): ?>
                        <p class="text-sm text-gray-600 truncate"><?php echo htmlspecialchars($feature['description']); ?></p>
                        <?php endif; ?>
                        
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                             <div class="flex items-center gap-1 text-gray-500 font-mono">
                                Order: <?php echo $feature['display_order']; ?>
                            </div>
                            <span class="px-2 py-0.5 rounded-full font-medium <?php echo $feature['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo $feature['is_active'] ? 'Active' : 'Hidden'; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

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

<script>
    function toggleEmojiPicker() {
        const picker = document.getElementById('emojiPicker');
        picker.classList.toggle('hidden');
    }
    
    function selectEmoji(emoji) {
        document.getElementById('iconInput').value = emoji;
        document.getElementById('emojiPicker').classList.add('hidden');
    }
    
    // Close emoji picker when clicking outside
    document.addEventListener('click', function(event) {
        const picker = document.getElementById('emojiPicker');
        const iconInput = document.getElementById('iconInput');
        const pickButton = event.target.closest('button[onclick="toggleEmojiPicker()"]');
        
        if (!picker.contains(event.target) && event.target !== iconInput && !pickButton) {
            picker.classList.add('hidden');
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
