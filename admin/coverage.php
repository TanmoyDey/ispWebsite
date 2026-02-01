<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM coverage_areas WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: coverage.php?msg=deleted");
    exit();
}

// Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE coverage_areas SET name=?, description=? WHERE id=?");
        $stmt->execute([$name, $description, $_POST['id']]);
        $message = "Coverage area updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO coverage_areas (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        $message = "New coverage area added!";
    }
}

$areas = $pdo->query("SELECT * FROM coverage_areas ORDER BY name ASC")->fetchAll();

$editArea = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM coverage_areas WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editArea = $stmt->fetch();
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Coverage Areas</h2>
        <p class="text-sm text-gray-500">Manage serviceable locations</p>
    </div>
</div>

<?php if ($message || isset($_GET['msg'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p><?php echo $message ?: ($_GET['msg'] == 'deleted' ? 'Area deleted successfully!' : ''); ?></p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editArea ? 'Edit Area' : 'Add New Area'; ?></h3>
            </div>
            <div class="p-6">
                <form action="coverage.php" method="POST" class="space-y-4">
                    <?php if ($editArea): ?><input type="hidden" name="id" value="<?php echo $editArea['id']; ?>"><?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Area Name</label>
                        <input type="text" name="name" value="<?php echo $editArea['name'] ?? ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description / Notes</label>
                        <input type="text" name="description" value="<?php echo $editArea['description'] ?? ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-md hover:bg-blue-700 shadow-sm transition">
                        <?php echo $editArea ? 'Update Area' : 'Add Area'; ?>
                    </button>
                    <?php if ($editArea): ?>
                        <a href="coverage.php" class="block text-center mt-2 text-sm text-gray-500">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700">Area List</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">Area Name</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php foreach ($areas as $area): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-700"><?php echo htmlspecialchars($area['name']); ?></td>
                            <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($area['description']); ?></td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <a href="?edit=<?php echo $area['id']; ?>" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                    <a href="?delete=<?php echo $area['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800 font-medium">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($areas)): ?>
                        <tr><td colspan="3" class="text-center py-6 text-gray-500">No coverage areas found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
