<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$msg = '';

// Ensure table exists
try {
    $pdo->query("SELECT 1 FROM legal_pages LIMIT 1");
} catch (PDOException $e) {
    $msg = "Legal pages table not found. Run apply_legal_pages_db.php first.";
}

// Save
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($msg)) {
    if (!csrf_verify()) {
        $msg = "Invalid security token. Please try again.";
    } elseif (in_array($page_key, ['privacy_policy', 'terms'])) {
    $page_key = $_POST['page_key'] ?? '';
    $hero_title = $_POST['hero_title'] ?? '';
    $hero_subtitle = $_POST['hero_subtitle'] ?? '';
    $content = $_POST['content'] ?? '';
    if (in_array($page_key, ['privacy_policy', 'terms'])) {
        try {
            $stmt = $pdo->prepare("UPDATE legal_pages SET hero_title=?, hero_subtitle=?, content=?, updated_at=NOW() WHERE page_key=?");
            $stmt->execute([$hero_title, $hero_subtitle, $content, $page_key]);
            $msg = "সেভ হয়েছে!";
        } catch (PDOException $e) {
            $msg = "Error: " . $e->getMessage();
        }
    }
    }
}

// Fetch both pages
$privacy = ['hero_title' => 'প্রাইভেসি পলিসি', 'hero_subtitle' => '', 'content' => ''];
$terms = ['hero_title' => 'শর্তাবলী', 'hero_subtitle' => '', 'content' => ''];
try {
    $stmt = $pdo->query("SELECT * FROM legal_pages WHERE page_key IN ('privacy_policy','terms')");
    while ($row = $stmt->fetch()) {
        if ($row['page_key'] === 'privacy_policy') $privacy = $row;
        if ($row['page_key'] === 'terms') $terms = $row;
    }
} catch (PDOException $e) {
    // use defaults
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Legal Pages</h2>
        <p class="text-sm text-gray-500">প্রাইভেসি পলিসি ও শর্তাবলী – ফুটার লিংক থেকে দেখানো হয়</p>
    </div>
    <div class="flex gap-2">
        <a href="../privacy.php" target="_blank" class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-blue-700">Privacy</a>
        <a href="../terms.php" target="_blank" class="bg-gray-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-gray-700">Terms</a>
    </div>
</div>

<?php if ($msg): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<?php if (!empty($msg) && strpos($msg, 'not found') !== false): ?>
    <p class="text-gray-600">Run: <a href="../apply_legal_pages_db.php" class="text-blue-600 underline">apply_legal_pages_db.php</a></p>
<?php else: ?>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
    <!-- Privacy Policy -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-4 border-b bg-blue-50">
            <h3 class="font-bold text-gray-800">প্রাইভেসি পলিসি</h3>
            <p class="text-xs text-gray-500">privacy.php</p>
        </div>
        <div class="p-6">
            <form method="POST" class="space-y-4">
                <?php csrf_field(); ?>
                <input type="hidden" name="page_key" value="privacy_policy">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Title</label>
                    <input type="text" name="hero_title" value="<?php echo htmlspecialchars($privacy['hero_title']); ?>" class="w-full rounded border-gray-300 p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" value="<?php echo htmlspecialchars($privacy['hero_subtitle'] ?? ''); ?>" class="w-full rounded border-gray-300 p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content (HTML)</label>
                    <textarea name="content" rows="12" class="w-full rounded border-gray-300 p-2 border font-mono text-sm"><?php echo htmlspecialchars($privacy['content'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-700">সেভ করুন</button>
            </form>
        </div>
    </div>

    <!-- Terms -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-4 border-b bg-gray-50">
            <h3 class="font-bold text-gray-800">শর্তাবলী</h3>
            <p class="text-xs text-gray-500">terms.php</p>
        </div>
        <div class="p-6">
            <form method="POST" class="space-y-4">
                <?php csrf_field(); ?>
                <input type="hidden" name="page_key" value="terms">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Title</label>
                    <input type="text" name="hero_title" value="<?php echo htmlspecialchars($terms['hero_title']); ?>" class="w-full rounded border-gray-300 p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" value="<?php echo htmlspecialchars($terms['hero_subtitle'] ?? ''); ?>" class="w-full rounded border-gray-300 p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content (HTML)</label>
                    <textarea name="content" rows="12" class="w-full rounded border-gray-300 p-2 border font-mono text-sm"><?php echo htmlspecialchars($terms['content'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-700">সেভ করুন</button>
            </form>
        </div>
    </div>
</div>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
