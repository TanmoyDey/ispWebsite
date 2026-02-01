<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: services.php");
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
        // Update
        $id = $_POST['id'];
        $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon=?, display_order=?, is_active=? WHERE id=?");
        $stmt->execute([$title, $description, $icon, $display_order, $is_active, $id]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO services (title, description, icon, display_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $icon, $display_order, $is_active]);
    }
    header("Location: services.php");
    exit();
}

// Fetch service for editing
$editService = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $editService = $stmt->fetch();
}

// Fetch all services
$stmt = $pdo->query("SELECT * FROM services ORDER BY display_order ASC");
$services = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Services</h2>
        <p class="text-sm text-gray-500">Manage service offerings</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    
    <!-- Left Column: Form -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editService ? 'Edit Service' : 'Add New Service'; ?></h3>
            </div>
            <div class="p-6">
                <form action="services.php" method="POST">
                    <?php if ($editService): ?>
                        <input type="hidden" name="id" value="<?php echo $editService['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" value="<?php echo $editService ? htmlspecialchars($editService['title']) : ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-32"><?php echo $editService ? htmlspecialchars($editService['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Emoji)</label>
                        <div class="flex">
                            <button type="button" onclick="toggleIconPicker()" class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm hover:bg-gray-100">
                                Choose 👇
                            </button>
                            <input type="text" id="iconInput" name="icon" value="<?php echo $editService ? htmlspecialchars($editService['icon']) : '📡'; ?>" required class="w-full rounded-r-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border text-center text-xl">
                        </div>
                        
                        <!-- Icon Picker Grid -->
                        <div id="iconPicker" class="hidden absolute z-10 bg-white border border-gray-200 shadow-xl rounded-lg p-2 mt-1 w-full max-w-xs grid grid-cols-6 gap-2 max-h-48 overflow-y-auto">
                            <!-- Network/Tech -->
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('📡')">📡</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🌐')">🌐</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('📶')">📶</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🖥️')">🖥️</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('💻')">💻</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('📱')">📱</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🔌')">🔌</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('⚡')">⚡</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🚀')">🚀</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('☁️')">☁️</button>
                            <!-- Support/Service -->
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🛠️')">🛠️</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('⚙️')">⚙️</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🔧')">🔧</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🎧')">🎧</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('👨‍💻')">👨‍💻</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('💬')">💬</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('📞')">📞</button>
                            <!-- Money/Payment -->
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('💳')">💳</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('💵')">💵</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('💸')">💸</button>
                            <!-- Media/Entertainment -->
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('📺')">📺</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🎬')">🎬</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🎮')">🎮</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('📹')">📹</button>
                            <!-- General -->
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🏠')">🏠</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🏢')">🏢</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🔒')">🔒</button>
                            <button type="button" class="text-xl p-1 hover:bg-blue-50 rounded" onclick="selectIcon('🛡️')">🛡️</button>
                        </div>
                    </div>

                    <script>
                        function toggleIconPicker() {
                            document.getElementById('iconPicker').classList.toggle('hidden');
                        }
                        function selectIcon(icon) {
                            document.getElementById('iconInput').value = icon;
                            document.getElementById('iconPicker').classList.add('hidden');
                        }
                        // Close picker when clicking outside
                        document.addEventListener('click', function(event) {
                            var picker = document.getElementById('iconPicker');
                            var button = event.target.closest('button');
                            var input = event.target.closest('input');
                            
                            // If click is NOT on the button, input, or inside the picker, hide the picker
                            if (!button?.onclick?.toString().includes('toggleIconPicker') && !event.target.closest('#iconPicker') && !input) {
                                picker.classList.add('hidden');
                            }
                        });
                    </script>
                    
                    <div class="flex items-center pt-2 mb-6">
                        <input type="checkbox" name="is_active" id="is_active" <?php echo ($editService && $editService['is_active']) || !$editService ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        <input type="hidden" name="display_order" value="<?php echo $editService ? $editService['display_order'] : '0'; ?>">
                    </div>
                    
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2.5 rounded-md hover:bg-blue-700 shadow-sm transition">
                            <?php echo $editService ? 'Update' : 'Add'; ?>
                        </button>
                        <?php if ($editService): ?>
                            <a href="services.php" class="flex-1 bg-gray-200 text-gray-700 font-bold py-2.5 rounded-md hover:bg-gray-300 shadow-sm transition text-center">Cancel</a>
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
                <h3 class="font-semibold text-gray-700">All Services</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($services); ?> Total</span>
            </div>
            
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 m-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            <strong>Note:</strong> Drag and drop cards to reorder services. The changes are saved automatically.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4" id="service-list">
                <?php foreach ($services as $service): ?>
                    <div class="border rounded-lg p-4 transition hover:shadow-md cursor-move <?php echo $service['is_active'] ? 'bg-white border-gray-200' : 'bg-gray-50 border-gray-200 opacity-75'; ?>" data-id="<?php echo $service['id']; ?>">
                        <div class="flex justify-between items-start mb-2">
                            <div class="h-10 w-10 bg-blue-50 rounded-lg flex items-center justify-center text-2xl shadow-sm">
                                <?php echo $service['icon']; ?>
                            </div>
                            <div class="flex space-x-1">
                                <a href="?edit=<?php echo $service['id']; ?>" class="text-gray-400 hover:text-blue-600 p-1">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <a href="?delete=<?php echo $service['id']; ?>" onclick="return confirm('Delete this service?')" class="text-gray-400 hover:text-red-600 p-1">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </div>
                        </div>
                        <h4 class="font-bold text-gray-800 text-lg mb-1"><?php echo htmlspecialchars($service['title']); ?></h4>
                        <p class="text-sm text-gray-600 line-clamp-2 min-h-[40px]"><?php echo htmlspecialchars($service['description']); ?></p>
                        
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                             <div class="flex items-center gap-1 text-gray-500 font-mono">
                                Order: <?php echo $service['display_order']; ?>
                            </div>
                            <span class="px-2 py-0.5 rounded-full font-medium <?php echo $service['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo $service['is_active'] ? 'Active' : 'Hidden'; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('service-list');
        var sortable = Sortable.create(el, {
            animation: 150,
            ghostClass: 'bg-blue-50', // Class name for the drop placeholder
            onEnd: function (evt) {
                var order = [];
                // Get all child divs
                var items = el.children;
                for (var i = 0; i < items.length; i++) {
                    order.push(items[i].getAttribute('data-id'));
                }
                
                // Send new order to server
                fetch('reorder_services.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({order: order})
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        console.log('Order updated!');
                    } else {
                        alert('Error saving order');
                    }
                })
                .catch((error) => {
                    console.error('Error:', error);
                });
            }
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>
