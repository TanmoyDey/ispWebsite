<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$msg = '';
$uploadDir = dirname(__DIR__) . '/uploads/client_logos';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

// Delete logo (only allow deleting files inside uploadDir)
if (isset($_GET['delete'])) {
    $file = basename($_GET['delete']);
    if (preg_match('/^[a-zA-Z0-9_\-\.]+\.(jpg|jpeg|png|gif|webp)$/i', $file)) {
        $path = $uploadDir . '/' . $file;
        $realPath = realpath($path);
        $realDir = realpath($uploadDir);
        if ($realPath && $realDir && strpos($realPath, $realDir) === 0 && is_file($realPath)) {
            @unlink($path);
            $msg = 'Logo deleted.';
        }
    }
    header("Location: client_logos.php?msg=" . urlencode($msg));
    exit();
}

// Upload new logo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_logo'])) {
    if (!csrf_verify()) {
        $msg = 'Invalid security token.';
    } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $newname = 'client_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . '/' . $newname)) {
                $msg = 'Logo uploaded successfully.';
            } else {
                $msg = 'Upload failed.';
            }
        } else {
            $msg = 'Only JPG, PNG, GIF, WEBP allowed.';
        }
    } else {
        $msg = 'Please select an image.';
    }
    header("Location: client_logos.php?msg=" . urlencode($msg));
    exit();
}

// List logos
$client_logos = [];
foreach (['jpg', 'jpeg', 'png', 'gif', 'webp'] as $ext) {
    foreach (glob($uploadDir . '/*.' . $ext) ?: [] as $path) {
        $client_logos[] = basename($path);
    }
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">আমাদের কর্পোরেট ক্লায়েন্ট – লোগো</h2>
        <p class="text-sm text-gray-500">হোমপেজের কর্পোরেট ক্লায়েন্ট সেকশনে এই লোগোগুলো দেখাবে। শুধু অ্যাডমিন থেকে আপলোড করুন।</p>
    </div>
    <a href="../index.php#happy-clients" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">হোমপেজে দেখুন</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h3 class="font-semibold text-gray-700">নতুন লোগো আপলোড</h3>
    </div>
    <div class="p-6">
        <form action="client_logos.php" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-end gap-4">
            <?php csrf_field(); ?>
            <input type="hidden" name="upload_logo" value="1">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">কোম্পানি লোগো (JPG, PNG, GIF, WEBP)</label>
                <input type="file" name="logo" accept=".jpg,.jpeg,.png,.gif,.webp" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>
            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700">আপলোড</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h3 class="font-semibold text-gray-700">আপলোডকৃত লোগো (<?php echo count($client_logos); ?>)</h3>
    </div>
    <div class="p-6">
        <?php if (empty($client_logos)): ?>
            <p class="text-gray-500">এখনও কোনো লোগো আপলোড হয়নি। উপরে থেকে আপলোড করুন।</p>
        <?php else: ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <?php foreach ($client_logos as $file): ?>
                    <div class="border border-gray-200 rounded-lg p-3 flex flex-col items-center">
                        <div class="h-20 w-full flex items-center justify-center bg-gray-50 rounded mb-2">
                            <img src="../uploads/client_logos/<?php echo htmlspecialchars($file); ?>" alt="Client" class="max-h-full max-w-full object-contain">
                        </div>
                        <a href="client_logos.php?delete=<?php echo urlencode($file); ?>" onclick="return confirm('এই লোগো ডিলিট করতে চান?');" class="text-red-600 text-sm hover:underline">ডিলিট</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
