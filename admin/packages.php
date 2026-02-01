<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Delete Package
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM packages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: packages.php?msg=deleted");
    exit();
}

// Add/Edit Package
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $speed = $_POST['speed'];
    $price = $_POST['price'];
    $features = $_POST['features'];
    $category = $_POST['category'] ?? 'home';
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    $display_order = (int)$_POST['display_order']; // Capture order

    $id = $_POST['id'] ?? null; // Get ID if exists for update

    if ($id) {
        // Update
        $stmt = $pdo->prepare("UPDATE packages SET name=?, speed=?, price=?, features=?, category=?, is_popular=?, display_order=? WHERE id=?");
        $stmt->execute([$name, $speed, $price, $features, $category, $is_popular, $display_order, $id]);
        $message = "Package updated successfully!";
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO packages (name, speed, price, features, category, is_popular, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $speed, $price, $features, $category, $is_popular, $display_order]);
        $message = "New package added successfully!";
    }
}

// Fetch all packages
$packages = $pdo->query("SELECT * FROM packages ORDER BY category DESC, display_order ASC")->fetchAll();

// Fetch single package for edit
$editPkg = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editPkg = $stmt->fetch();
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Internet Packages</h2>
        <p class="text-sm text-gray-500">Manage speed plans and pricing (Home & Corporate)</p>
    </div>
    <?php if (!$editPkg): ?>
    <button onclick="document.getElementById('name').focus()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow-sm transition">
        + Create New
    </button>
    <?php endif; ?>
</div>

<?php if ($message || isset($_GET['msg'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p><?php echo htmlspecialchars($message ?: (isset($_GET['msg']) && $_GET['msg'] === 'deleted' ? 'Package deleted successfully!' : ''), ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    
    <!-- Left Column: Form -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editPkg ? 'Edit Package' : 'Create Package'; ?></h3>
            </div>
            <div class="p-6">
                <form action="packages.php" method="POST">
                    <?php csrf_field(); ?>
                    <?php if ($editPkg): ?><input type="hidden" name="id" value="<?php echo $editPkg['id']; ?>"><?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Package Name</label>
                        <input type="text" id="name" name="name" value="<?php echo $editPkg['name'] ?? ''; ?>" placeholder="e.g. Silver Plan" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                            <option value="home" <?php echo ($editPkg['category'] ?? '') === 'home' ? 'selected' : ''; ?>>Home</option>
                            <option value="corporate" <?php echo ($editPkg['category'] ?? '') === 'corporate' ? 'selected' : ''; ?>>Corporate</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                             <label class="block text-sm font-medium text-gray-700 mb-1">Speed</label>
                             <input type="text" name="speed" value="<?php echo $editPkg['speed'] ?? ''; ?>" placeholder="e.g. 20 Mbps" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                        <div>
                             <label class="block text-sm font-medium text-gray-700 mb-1">Price (Tk)</label>
                             <input type="number" name="price" value="<?php echo $editPkg['price'] ?? ''; ?>" placeholder="e.g. 800" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Features (Comma separated)</label>
                        <textarea name="features" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-24" placeholder="Unlimited Data, 24/7 Support, ..."><?php echo $editPkg['features'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="col-span-2 flex items-center">
                            <input type="checkbox" name="is_popular" id="is_popular" <?php echo (isset($editPkg['is_popular']) && $editPkg['is_popular']) ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_popular" class="ml-2 block text-sm text-gray-900">Mark as Popular</label>
                        </div>
                        <div class="col-span-2">
                             <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                             <input type="number" name="display_order" value="<?php echo $editPkg['display_order'] ?? 0; ?>" placeholder="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-md hover:bg-blue-700 shadow-sm transition">
                        <?php echo $editPkg ? 'Update Package' : 'Create Package'; ?>
                    </button>
                    <?php if ($editPkg): ?>
                        <a href="packages.php" class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: List -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
             <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">Existing Plans</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($packages); ?> Total</span>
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
                            <strong>Note:</strong> Packages are sorted by Category and Order.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">Package Name</th>
                            <th class="px-6 py-3">Speed</th>
                            <th class="px-6 py-3">Price</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="package-list">
                        <?php foreach ($packages as $pkg): ?>
                        <tr class="hover:bg-gray-50 transition cursor-move" data-id="<?php echo $pkg['id']; ?>">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <span class="font-bold text-gray-800"><?php echo htmlspecialchars($pkg['name']); ?></span>
                                    <?php if ($pkg['category'] == 'corporate'): ?>
                                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Corp</span>
                                    <?php else: ?>
                                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Home</span>
                                    <?php endif; ?>
                                    <?php if ($pkg['is_popular']): ?>
                                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Popular</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="<?php echo htmlspecialchars($pkg['features']); ?>">
                                    <?php echo htmlspecialchars($pkg['features']); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-600">
                                <?php echo htmlspecialchars($pkg['speed']); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded">৳<?php echo number_format($pkg['price']); ?></span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 font-mono">
                                #<?php echo htmlspecialchars($pkg['display_order']); ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded">Active</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <a href="?edit=<?php echo $pkg['id']; ?>" class="text-white bg-blue-500 hover:bg-blue-600 p-2 rounded-md transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <a href="?delete=<?php echo $pkg['id']; ?>" onclick="return confirm('Are you sure?')" class="text-white bg-red-500 hover:bg-red-600 p-2 rounded-md transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($packages)): ?>
                        <tr><td colspan="4" class="text-center py-6 text-gray-500">No packages created yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('package-list');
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
                fetch('reorder_packages.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({order: order})
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        // Optional: Show a toast or small notification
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
