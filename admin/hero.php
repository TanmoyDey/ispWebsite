<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM hero_slides WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: hero.php");
    exit();
}

// Handle Add/Edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $button_text = $_POST['button_text'];
    $button_link = $_POST['button_link'];
    $display_order = $_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $image_path = $_POST['existing_image'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'hero_' . time() . '.' . $ext;
            $upload_path = '../uploads/hero/' . $newname;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_path = 'uploads/hero/' . $newname;
            }
        }
    }
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("UPDATE hero_slides SET title=?, description=?, image_path=?, button_text=?, button_link=?, display_order=?, is_active=? WHERE id=?");
        $stmt->execute([$title, $description, $image_path, $button_text, $button_link, $display_order, $is_active, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO hero_slides (title, description, image_path, button_text, button_link, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image_path, $button_text, $button_link, $display_order, $is_active]);
    }
    header("Location: hero.php");
    exit();
}

// Fetch slide for editing
$editSlide = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM hero_slides WHERE id = ?");
    $stmt->execute([$id]);
    $editSlide = $stmt->fetch();
}

// Fetch all slides
$stmt = $pdo->query("SELECT * FROM hero_slides ORDER BY display_order ASC");
$slides = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Hero Slides</h2>
        <p class="text-sm text-gray-500">Manage homepage banner slides</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    
    <!-- Left Column: Form -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editSlide ? 'Edit Slide' : 'Add New Slide'; ?></h3>
            </div>
            <div class="p-6">
                <form action="hero.php" method="POST" enctype="multipart/form-data">
                    <?php if ($editSlide): ?>
                        <input type="hidden" name="id" value="<?php echo $editSlide['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $editSlide['image_path']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" value="<?php echo $editSlide ? htmlspecialchars($editSlide['title']) : ''; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border h-24"><?php echo $editSlide ? htmlspecialchars($editSlide['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hero Image</label>
                        <?php if ($editSlide && $editSlide['image_path']): ?>
                            <div class="mb-2">
                                <img src="../<?php echo $editSlide['image_path']; ?>" alt="Current" class="w-full h-32 object-cover rounded border">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                            <input type="text" name="button_text" value="<?php echo $editSlide ? htmlspecialchars($editSlide['button_text']) : 'প্যাকেজ দেখুন'; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Button Link</label>
                            <input type="text" name="button_link" value="<?php echo $editSlide ? htmlspecialchars($editSlide['button_link']) : '#packages'; ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-1/2 pr-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                            <input type="number" name="display_order" value="<?php echo $editSlide ? $editSlide['display_order'] : '0'; ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                        </div>
                        <div class="flex items-center pt-6 pl-2">
                            <input type="checkbox" name="is_active" id="is_active" <?php echo ($editSlide && $editSlide['is_active']) || !$editSlide ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-md hover:bg-blue-700 shadow-sm transition">
                        <?php echo $editSlide ? 'Update Slide' : 'Add Slide'; ?>
                    </button>
                    
                    <?php if ($editSlide): ?>
                        <a href="hero.php" class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: List -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">All Slides</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($slides); ?> Total</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">Image</th>
                            <th class="px-6 py-3">Content</th>
                            <th class="px-6 py-3 text-center">Order</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($slides as $slide): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 w-32">
                                <?php if ($slide['image_path']): ?>
                                    <img src="../<?php echo $slide['image_path']; ?>" alt="Slide" class="h-16 w-24 object-cover rounded shadow-sm">
                                <?php else: ?>
                                    <div class="h-16 w-24 bg-gray-200 rounded flex items-center justify-center text-gray-400 text-xs">No Image</div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800"><?php echo htmlspecialchars($slide['title']); ?></p>
                                <p class="text-sm text-gray-500 truncate max-w-xs"><?php echo htmlspecialchars($slide['description']); ?></p>
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-sm">
                                <?php echo $slide['display_order']; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $slide['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo $slide['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <a href="?edit=<?php echo $slide['id']; ?>" class="text-white bg-blue-500 hover:bg-blue-600 p-2 rounded-md transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <a href="?delete=<?php echo $slide['id']; ?>" onclick="return confirm('Are you sure you want to delete this slide?')" class="text-white bg-red-500 hover:bg-red-600 p-2 rounded-md transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($slides)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500">No slides found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
