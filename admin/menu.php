<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: menu.php?msg=deleted");
    exit();
}

// Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $type = $_POST['type']; // 'page' or 'custom'
    $display_order = $_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $url = null;
    $page_id = null;

    if ($type == 'page') {
        $page_id = $_POST['page_id'];
        $url = ''; // Will be resolved dynamically or stored as empty
    } else {
        $url = $_POST['url'];
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE menu_items SET title=?, url=?, page_id=?, type=?, display_order=?, is_active=? WHERE id=?");
        $stmt->execute([$title, $url, $page_id, $type, $display_order, $is_active, $_POST['id']]);
        $message = "Menu item updated!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO menu_items (title, url, page_id, type, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $url, $page_id, $type, $display_order, $is_active]);
        $message = "New menu item added!";
    }
}

// Fetch Data
$menuItems = $pdo->query("
    SELECT m.*, p.title as page_title 
    FROM menu_items m 
    LEFT JOIN pages p ON m.page_id = p.id 
    ORDER BY m.display_order ASC
")->fetchAll();

$pages = $pdo->query("SELECT * FROM pages WHERE status='active' ORDER BY title ASC")->fetchAll();

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editItem = $stmt->fetch();
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Menu Manager</h2>
        <p class="text-sm text-gray-500">Manage website navigation links</p>
    </div>
</div>

<?php if ($message || isset($_GET['msg'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p><?php echo $message ?: ($_GET['msg'] == 'deleted' ? 'Deleted successfully!' : ''); ?></p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editItem ? 'Edit Item' : 'Add New Item'; ?></h3>
            </div>
            <div class="p-6">
                <form action="menu.php" method="POST" class="space-y-4">
                    <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo $editItem['id']; ?>"><?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" value="<?php echo $editItem['title'] ?? ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="e.g. Home">
                    </div>
                    
                    <!-- Type Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="type" value="custom" class="text-blue-600 focus:ring-blue-500" checked onclick="toggleType('custom')">
                                <span class="ml-2 text-sm text-gray-700">Custom Link</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="type" value="page" class="text-blue-600 focus:ring-blue-500" <?php echo ($editItem && $editItem['type'] == 'page') ? 'checked' : ''; ?> onclick="toggleType('page')">
                                <span class="ml-2 text-sm text-gray-700">Dynamic Page</span>
                            </label>
                        </div>
                    </div>

                    <!-- Custom URL Input -->
                    <div id="custom-input" class="<?php echo ($editItem && $editItem['type'] == 'page') ? 'hidden' : ''; ?>">
                         <label class="block text-sm font-medium text-gray-700 mb-1">URL / Link</label>
                         <input type="text" name="url" value="<?php echo $editItem['url'] ?? ''; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="e.g. index.php or https://...">
                    </div>

                    <!-- Page Select Input -->
                    <div id="page-input" class="<?php echo ($editItem && $editItem['type'] == 'page') ? '' : 'hidden'; ?>">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Page</label>
                        <select name="page_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                            <option value="">-- Choose a Page --</option>
                            <?php foreach ($pages as $p): ?>
                                <option value="<?php echo $p['id']; ?>" <?php echo ($editItem && $editItem['page_id'] == $p['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($p['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                         <p class="text-xs text-gray-500 mt-1">Don't see your page? <a href="pages.php" class="text-blue-600 underline">Create it here</a>.</p>
                    </div>

                    <div class="flex items-center pt-2">
                        <input type="checkbox" name="is_active" id="is_active" <?php echo ($editItem && $editItem['is_active']) || !$editItem ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        <!-- Hidden order input to satisfy POST requirement or default to 0 -->
                        <input type="hidden" name="display_order" value="<?php echo $editItem['display_order'] ?? 0; ?>">
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-md hover:bg-blue-700 shadow-sm transition">
                        <?php echo $editItem ? 'Update Item' : 'Add Item'; ?>
                    </button>
                    <?php if ($editItem): ?>
                        <a href="menu.php" class="block text-center mt-2 text-sm text-gray-500">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">Menu Structure</h3>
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
                            <strong>Note:</strong> Drag and drop rows to reorder menu items. The changes are saved automatically.
                        </p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">Title</th>
                            <th class="px-6 py-3">Destination</th>
                            <th class="px-6 py-3 text-center">Order</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm" id="menu-list">
                        <?php foreach ($menuItems as $item): ?>
                        <tr class="hover:bg-gray-50 transition cursor-move" data-id="<?php echo $item['id']; ?>">
                            <td class="px-6 py-4 font-bold text-gray-700"><?php echo htmlspecialchars($item['title']); ?></td>
                            <td class="px-6 py-4 text-gray-600">
                                <?php if ($item['type'] == 'page'): ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                        Page: <?php echo htmlspecialchars($item['page_title'] ?? 'Unknown'); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="font-mono text-xs"><?php echo htmlspecialchars($item['url']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-gray-400">#<?php echo $item['display_order']; ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-0.5 rounded-full font-medium <?php echo $item['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                    <?php echo $item['is_active'] ? 'Active' : 'Hidden'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <a href="?edit=<?php echo $item['id']; ?>" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                    <a href="?delete=<?php echo $item['id']; ?>" onclick="return confirm('Delete this item?')" class="text-red-600 hover:text-red-800 font-medium">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($menuItems)): ?>
                        <tr><td colspan="5" class="text-center py-6 text-gray-500">No menu items found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleType(type) {
        if (type === 'page') {
            document.getElementById('page-input').classList.remove('hidden');
            document.getElementById('custom-input').classList.add('hidden');
        } else {
            document.getElementById('page-input').classList.add('hidden');
            document.getElementById('custom-input').classList.remove('hidden');
        }
    }
</script>

<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('menu-list');
        var sortable = Sortable.create(el, {
            animation: 150,
            handle: 'tr', // Draggable by the whole row
            cursor: 'move',
            onEnd: function (evt) {
                var order = [];
                // Get all rows
                var rows = el.getElementsByTagName('tr');
                for (var i = 0; i < rows.length; i++) {
                    order.push(rows[i].getAttribute('data-id'));
                }
                
                // Send new order to server
                fetch('reorder_menu.php', {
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
