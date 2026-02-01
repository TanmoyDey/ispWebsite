<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Delete
if (isset($_GET['delete']) && ctype_digit((string)$_GET['delete'])) {
    $pdo->prepare("DELETE FROM ai_chat_training WHERE id = ?")->execute([(int)$_GET['delete']]);
    header("Location: ai_chat_training.php?deleted=1");
    exit();
}

// Add / Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keywords = trim($_POST['keywords'] ?? '');
    $response = trim($_POST['response'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    if ($keywords !== '' && $response !== '') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            $pdo->prepare("UPDATE ai_chat_training SET keywords=?, response=?, is_active=?, sort_order=?, updated_at=NOW() WHERE id=?")
                ->execute([$keywords, $response, $is_active, $sort_order, $id]);
        } else {
            $pdo->prepare("INSERT INTO ai_chat_training (keywords, response, is_active, sort_order) VALUES (?, ?, ?, ?)")
                ->execute([$keywords, $response, $is_active, $sort_order]);
        }
        header("Location: ai_chat_training.php?saved=1");
        exit();
    }
}

// Edit লোড
$editRow = null;
if (isset($_GET['edit']) && ctype_digit((string)$_GET['edit'])) {
    $editRow = $pdo->prepare("SELECT * FROM ai_chat_training WHERE id = ?");
    $editRow->execute([(int)$_GET['edit']]);
    $editRow = $editRow->fetch();
}

try {
    $list = $pdo->query("SELECT * FROM ai_chat_training ORDER BY sort_order ASC, id ASC")->fetchAll();
} catch (PDOException $e) {
    $list = [];
}

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">AI চ্যাট ট্রেনিং</h2>
    <p class="text-sm text-gray-500">কীওয়ার্ড ও উত্তর যোগ করুন। ইউজার মেসেজে যেকোনো কীওয়ার্ড ম্যাচ করলে বট এই উত্তর দেবে।</p>
</div>

<?php if (isset($_GET['saved'])): ?>
<div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">সেভ হয়েছে।</div>
<?php endif; ?>
<?php if (isset($_GET['deleted'])): ?>
<div class="mb-4 p-3 bg-amber-100 border border-amber-400 text-amber-700 rounded-lg text-sm">ডিলিট হয়েছে।</div>
<?php endif; ?>

<!-- ফর্ম: যোগ / এডিট -->
<div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <h3 class="font-semibold text-gray-700"><?php echo $editRow ? 'এডিট করুন' : 'নতুন অপশন যোগ করুন'; ?></h3>
    </div>
    <div class="p-6">
        <form method="post" action="ai_chat_training.php">
            <?php if ($editRow): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editRow['id']; ?>">
            <?php endif; ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">কীওয়ার্ড (কমা দিয়ে আলাদা)</label>
                    <input type="text" name="keywords" value="<?php echo $editRow ? htmlspecialchars($editRow['keywords']) : ''; ?>" required
                           placeholder="অফার, offer, ডিসকাউন্ট, discount"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <p class="text-xs text-gray-500 mt-1">ইউজার মেসেজে যেকোনো একটি ম্যাচ করলেই এই উত্তর দেবে।</p>
                </div>
                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" <?php echo (!$editRow || !empty($editRow['is_active'])) ? 'checked' : ''; ?> class="rounded border-gray-300">
                        <span class="text-sm text-gray-700">সক্রিয়</span>
                    </label>
                    <label class="text-sm text-gray-700">অর্ডার</label>
                    <input type="number" name="sort_order" value="<?php echo $editRow ? (int)$editRow['sort_order'] : 0; ?>" class="w-20 rounded border border-gray-300 px-2 py-1 text-sm">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">উত্তর (বট যা বলবে)</label>
                <textarea name="response" rows="3" required placeholder="আমাদের চলতি অফার জানতে সাপোর্টে যোগাযোগ করুন।"
                          class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-blue-500 text-sm"><?php echo $editRow ? htmlspecialchars($editRow['response']) : ''; ?></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium"><?php echo $editRow ? 'আপডেট' : 'যোগ করুন'; ?></button>
                <?php if ($editRow): ?>
                <a href="ai_chat_training.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">বাতিল</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- তালিকা -->
<div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
        <h3 class="font-semibold text-gray-700">ট্রেনিং অপশনসমূহ</h3>
        <span class="bg-gray-200 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($list); ?> টি</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3 font-medium">অর্ডার</th>
                    <th class="px-6 py-3 font-medium">কীওয়ার্ড</th>
                    <th class="px-6 py-3 font-medium">উত্তর</th>
                    <th class="px-6 py-3 font-medium">স্ট্যাটাস</th>
                    <th class="px-6 py-3 font-medium">কর্ম</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($list as $row): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo (int)$row['sort_order']; ?></td>
                    <td class="px-6 py-4 text-sm text-gray-800 max-w-xs truncate" title="<?php echo htmlspecialchars($row['keywords']); ?>"><?php echo htmlspecialchars($row['keywords']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-700 max-w-md truncate" title="<?php echo htmlspecialchars($row['response']); ?>"><?php echo htmlspecialchars($row['response']); ?></td>
                    <td class="px-6 py-4">
                        <?php if (!empty($row['is_active'])): ?>
                        <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-0.5 rounded">সক্রিয়</span>
                        <?php else: ?>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded">বন্ধ</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="ai_chat_training.php?edit=<?php echo (int)$row['id']; ?>" class="text-blue-600 hover:underline mr-2">এডিট</a>
                        <a href="ai_chat_training.php?delete=<?php echo (int)$row['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('ডিলিট করতে চান?');">ডিলিট</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($list)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">এখনও কোনো ট্রেনিং অপশন নেই। উপরের ফর্ম থেকে যোগ করুন।</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-gray-700 space-y-2">
    <p><strong>কিভাবে কাজ করে:</strong> কীওয়ার্ড ফিল্ডে একাধিক শব্দ কমা দিয়ে লিখুন (যেমন: অফার, offer, ডিসকাউন্ট)। ইউজার চ্যাটে যেকোনো একটি শব্দ থাকলে বট ওই রোয়ের "উত্তর" টেক্সটটি দেখাবে। উপরের অপশনগুলো নিচের ডিফল্ট উত্তরগুলোর চেয়ে আগে চেক হয়।</p>
    <p><strong>AI মডেলে অটোমেটিক যোগ:</strong> আপনি এখানে যে প্রশ্ন-উত্তর ট্রেনিং দেন, সেগুলো অটোমেটিকভাবে AI মডেলের কনটেক্সটে যায়। cbot/config.php এ সঠিক API কী (OpenRouter/OpenAI ইত্যাদি) সেট করলে বট সেই মডেল দিয়ে উত্তর দেবার সময় আপনার ট্রেনিং ডেটা ব্যবহার করবে।</p>
</div>

<?php require_once 'includes/footer.php'; ?>
