<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM pages WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: pages.php?msg=deleted");
    exit();
}

// Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    // Simple Auto-Slug if empty
    $slug = $_POST['slug'] ?: strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $content = $_POST['content'];
    $status = $_POST['status'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE pages SET title=?, slug=?, content=?, status=? WHERE id=?");
        $stmt->execute([$title, $slug, $content, $status, $_POST['id']]);
        $message = "Page updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO pages (title, slug, content, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $content, $status]);
        $message = "New page created successfully!";
    }
}

$pages = $pdo->query("SELECT * FROM pages ORDER BY created_at DESC")->fetchAll();

$editPage = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editPage = $stmt->fetch();
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Page Manager</h2>
        <p class="text-sm text-gray-500">Create and manage content pages</p>
    </div>
    <?php if (!$editPage): ?>
    <button onclick="document.getElementById('form-section').scrollIntoView({behavior: 'smooth'}); document.getElementById('title').focus()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow-sm transition">
        + Create New Page
    </button>
    <?php endif; ?>
</div>

<?php if ($message || isset($_GET['msg'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p><?php echo $message ?: ($_GET['msg'] == 'deleted' ? 'Page deleted successfully!' : ''); ?></p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- List -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
             <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700">All Pages</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php foreach ($pages as $p): ?>
                        <tr class="hover:bg-gray-50 transition <?php echo (isset($_GET['edit']) && $_GET['edit'] == $p['id']) ? 'bg-blue-50' : ''; ?>">
                            <td class="px-4 py-3">
                                <div class="font-bold text-gray-700"><?php echo htmlspecialchars($p['title']); ?></div>
                                <div class="text-xs text-gray-500 font-mono">/page.php?slug=<?php echo htmlspecialchars($p['slug']); ?></div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold <?php echo $p['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'; ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="?edit=<?php echo $p['id']; ?>" class="text-blue-600 hover:text-blue-800 font-bold mr-2">Edit</a>
                                <a href="?delete=<?php echo $p['id']; ?>" onclick="return confirm('Delete this page?')" class="text-red-500 hover:text-red-700">Del</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($pages)): ?>
                        <tr><td colspan="3" class="text-center py-6 text-gray-500">No pages found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-2" id="form-section">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editPage ? 'Edit Page' : 'Create New Page'; ?></h3>
            </div>
            <div class="p-6">
                <form action="pages.php" method="POST">
                    <?php if ($editPage): ?><input type="hidden" name="id" value="<?php echo $editPage['id']; ?>"><?php endif; ?>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Page Title</label>
                            <input type="text" id="title" name="title" value="<?php echo $editPage['title'] ?? ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="e.g. Terms of Service">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug (URL Segment)</label>
                            <input type="text" name="slug" value="<?php echo $editPage['slug'] ?? ''; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="Auto-generated if empty">
                        </div>
                    </div>

                     <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Content (HTML)</label>
                        <p class="text-xs text-gray-500 mb-2">You can use standard HTML tags like &lt;h1&gt;, &lt;p&gt;, &lt;ul&gt; etc.</p>
                        <textarea name="content" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-96 font-mono text-sm"><?php echo htmlspecialchars($editPage['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                            <option value="active" <?php echo ($editPage && $editPage['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($editPage && $editPage['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" class="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-md hover:bg-blue-700 shadow-sm transition">
                            <?php echo $editPage ? 'Update Page' : 'Create Page'; ?>
                        </button>
                        <?php if ($editPage): ?>
                            <a href="pages.php" class="bg-gray-200 text-gray-700 font-bold py-2.5 px-6 rounded-md hover:bg-gray-300 transition">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
