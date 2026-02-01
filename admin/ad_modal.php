<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$msg = '';
$uploadDir = dirname(__DIR__) . '/uploads/ad_modal';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ad_modal_form'])) {
    if (!csrf_verify()) {
        $msg = 'Invalid security token.';
    } else {
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $link_url = trim($_POST['link_url'] ?? '');
        $image_path = $_POST['existing_image'] ?? null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $newname = 'ad_modal_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $newname)) {
                    $image_path = 'uploads/ad_modal/' . $newname;
                }
            }
        }

        try {
            $stmt = $pdo->prepare("UPDATE ad_modal_settings SET is_active=?, image_path=?, link_url=? WHERE id=1");
            $stmt->execute([$is_active, $image_path, $link_url]);
            $msg = 'Popup Ad সেটিংস সেভ হয়েছে।';
        } catch (PDOException $e) {
            $msg = 'Error: ' . $e->getMessage();
        }
    }
    header("Location: ad_modal.php?msg=" . urlencode($msg));
    exit();
}

$ad_modal = ['is_active' => 0, 'image_path' => null, 'link_url' => null];
try {
    $stmt = $pdo->query("SELECT * FROM ad_modal_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $ad_modal = $row;
    }
} catch (PDOException $e) {
    // table may not exist
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Popup Ad (ইমেজ বিজ্ঞাপন মডাল)</h2>
        <p class="text-sm text-gray-500">সাইটে ভিজিট করলেই একটি মডালে ইমেজ বিজ্ঞাপন দেখাবে। ক্রস দিয়ে বন্ধ করা যাবে।</p>
    </div>
    <a href="../index.php" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">সাইট দেখুন</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden max-w-2xl">
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h3 class="font-semibold text-gray-700">সেটিংস</h3>
    </div>
    <div class="p-6">
        <form action="ad_modal.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php csrf_field(); ?>
            <input type="hidden" name="ad_modal_form" value="1">
            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($ad_modal['image_path'] ?? ''); ?>">

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo !empty($ad_modal['is_active']) ? 'checked' : ''; ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="text-gray-700 font-medium">পপআপ অ্যাড চালু রাখুন (সাইটে ঢুকলেই মডাল দেখাবে)</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">বিজ্ঞাপন ইমেজ</label>
                <?php if (!empty($ad_modal['image_path']) && file_exists('../' . $ad_modal['image_path'])): ?>
                    <p class="mb-2">
                        <img src="../<?php echo htmlspecialchars($ad_modal['image_path']); ?>" alt="Current" class="max-w-xs rounded border border-gray-200">
                    </p>
                <?php endif; ?>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700">
                <p class="text-xs text-gray-500 mt-1">খালি রাখলে বর্তমান ইমেজ থাকবে। নতুন দিলে রিপ্লেস হবে।</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">লিঙ্ক URL (ঐচ্ছিক – ইমেজে ক্লিক করলে এই ঠিকানায় যাবে)</label>
                <input type="url" name="link_url" value="<?php echo htmlspecialchars($ad_modal['link_url'] ?? ''); ?>" placeholder="https://..." class="w-full rounded-md border border-gray-300 p-2.5">
            </div>

            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700">সেভ করুন</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
