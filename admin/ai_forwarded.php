<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Mark as read (optional)
if (isset($_GET['mark_read']) && ctype_digit($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $pdo->prepare("UPDATE ai_forwarded_queries SET is_read = 1 WHERE id = ?")->execute([$id]);
    header("Location: ai_forwarded.php");
    exit();
}

try {
    $queries = $pdo->query("SELECT * FROM ai_forwarded_queries ORDER BY created_at DESC")->fetchAll();
    $unreadCount = $pdo->query("SELECT COUNT(*) FROM ai_forwarded_queries WHERE is_read = 0")->fetchColumn();
} catch (PDOException $e) {
    $queries = [];
    $unreadCount = 0;
}

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">AI চ্যাট – অফ-টপিক প্রশ্ন</h2>
    <p class="text-sm text-gray-500">যে প্রশ্নগুলো বায়েজিদ অনলাইন সেবা সম্পর্কিত নয়, সেগুলো এখানে অ্যাডমিনের কাছে পাঠানো হয়েছে।</p>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
        <h3 class="font-semibold text-gray-700">ফরওয়ার্ড করা প্রশ্নসমূহ</h3>
        <?php if ($unreadCount > 0): ?>
        <span class="bg-amber-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo (int)$unreadCount; ?> নতুন</span>
        <?php endif; ?>
        <span class="bg-gray-200 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($queries); ?> টি</span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 border-b font-medium">তারিখ ও সময়</th>
                    <th class="px-6 py-4 border-b font-medium">প্রশ্ন</th>
                    <th class="px-6 py-4 border-b font-medium">IP</th>
                    <th class="px-6 py-4 border-b font-medium">স্ট্যাটাস</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($queries as $row): ?>
                <tr class="hover:bg-blue-50 transition duration-150 <?php echo empty($row['is_read']) ? 'bg-amber-50/50' : ''; ?>">
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap align-top">
                        <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                        <br>
                        <span class="text-xs text-gray-400"><?php echo date('h:i A', strtotime($row['created_at'])); ?></span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700 leading-relaxed align-top">
                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 max-w-md">
                            <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 align-top"><?php echo htmlspecialchars($row['ip_address'] ?? '—'); ?></td>
                    <td class="px-6 py-4 text-sm align-top">
                        <?php if (empty($row['is_read'])): ?>
                        <a href="ai_forwarded.php?mark_read=<?php echo (int)$row['id']; ?>" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 hover:bg-amber-200">নতুন · পঠিত মার্ক করুন</a>
                        <?php else: ?>
                        <span class="text-gray-400 text-xs">পঠিত</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($queries)): ?>
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <svg class="h-12 w-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            <span class="text-base font-medium">এখনও কোনো অফ-টপিক প্রশ্ন আসেনি</span>
                            <p class="text-sm mt-1">AI চ্যাটে বায়েজিদ অনলাইন সেবা ছাড়া অন্য কিছু জিজ্ঞাসা করলে সেটা এখানে দেখাবে।</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
