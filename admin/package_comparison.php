<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM package_features WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: package_comparison.php?msg=deleted");
    exit();
}

// Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $feature_name = $_POST['feature_name'];
    $basic = $_POST['basic'];
    $standard = $_POST['standard'];
    $premium = $_POST['premium'];
    $business = $_POST['business'];
    $display_order = $_POST['display_order'] ?? 0;

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE package_features SET feature_name=?, basic=?, standard=?, premium=?, business=?, display_order=? WHERE id=?");
        $stmt->execute([$feature_name, $basic, $standard, $premium, $business, $display_order, $_POST['id']]);
        $message = "Feature updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO package_features (feature_name, basic, standard, premium, business, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$feature_name, $basic, $standard, $premium, $business, $display_order]);
        $message = "New feature added successfully!";
    }
}

$features = $pdo->query("SELECT * FROM package_features ORDER BY display_order ASC")->fetchAll();

$editFeature = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM package_features WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editFeature = $stmt->fetch();
}

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Package Comparison Manager</h2>
    <p class="text-sm text-gray-500">Manage comparison features displayed on the package page</p>
</div>

<!-- User Instruction Note -->
<div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded shadow-sm">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <h4 class="font-bold text-blue-900 mb-1">📋 Instructions</h4>
            <ul class="text-sm text-blue-800 space-y-1">
                <li>• <strong>Feature Name:</strong> Name of the feature (e.g., "Download Speed")</li>
                <li>• <strong>Package Values:</strong> Use "yes"/"no" for boolean features, or specific values like "10 Mbps"</li>
                <li>• <strong>Display Order:</strong> Lower numbers appear first (1, 2, 3...)</li>
                <li>• Features with "yes" will show ✅, "no" will show ❌ on the website</li>
            </ul>
        </div>
    </div>
</div>

<?php if ($message || isset($_GET['msg'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p><?php echo $message ?: ($_GET['msg'] == 'deleted' ? 'Feature deleted successfully!' : ''); ?></p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    <!-- List -->
    <div>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700">All Features</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Feature Name</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($features as $f): ?>
                        <tr class="hover:bg-gray-50 transition <?php echo (isset($_GET['edit']) && $_GET['edit'] == $f['id']) ? 'bg-blue-50' : ''; ?>">
                            <td class="px-4 py-3 text-gray-500">#<?php echo $f['display_order']; ?></td>
                            <td class="px-4 py-3 font-semibold text-gray-800"><?php echo htmlspecialchars($f['feature_name']); ?></td>
                            <td class="px-4 py-3 text-right">
                                <a href="?edit=<?php echo $f['id']; ?>" class="text-blue-600 hover:text-blue-800 font-bold mr-2">Edit</a>
                                <a href="?delete=<?php echo $f['id']; ?>" onclick="return confirm('Delete this feature?')" class="text-red-500 hover:text-red-700">Del</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($features)): ?>
                        <tr><td colspan="3" class="text-center py-6 text-gray-500">No features found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editFeature ? 'Edit Feature' : 'Add New Feature'; ?></h3>
            </div>
            <div class="p-6">
                <form action="package_comparison.php" method="POST">
                    <?php if ($editFeature): ?><input type="hidden" name="id" value="<?php echo $editFeature['id']; ?>"><?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Feature Name</label>
                        <input type="text" name="feature_name" value="<?php echo $editFeature['feature_name'] ?? ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="e.g. Download Speed">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Basic Package</label>
                            <input type="text" name="basic" value="<?php echo $editFeature['basic'] ?? 'no'; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="yes/no or value">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Standard Package</label>
                            <input type="text" name="standard" value="<?php echo $editFeature['standard'] ?? 'no'; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="yes/no or value">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Premium Package</label>
                            <input type="text" name="premium" value="<?php echo $editFeature['premium'] ?? 'no'; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="yes/no or value">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Business Package</label>
                            <input type="text" name="business" value="<?php echo $editFeature['business'] ?? 'no'; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="yes/no or value">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                        <input type="number" name="display_order" value="<?php echo $editFeature['display_order'] ?? 0; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="0">
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" class="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-md hover:bg-blue-700 shadow-sm transition">
                            <?php echo $editFeature ? 'Update Feature' : 'Add Feature'; ?>
                        </button>
                        <?php if ($editFeature): ?>
                            <a href="package_comparison.php" class="bg-gray-200 text-gray-700 font-bold py-2.5 px-6 rounded-md hover:bg-gray-300 transition">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
