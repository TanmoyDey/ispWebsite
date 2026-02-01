<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Customer Messages</h2>
    <p class="text-sm text-gray-500">Inquiries from the contact form</p>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
        <h3 class="font-semibold text-gray-700">Inbox</h3>
        <span class="bg-gray-200 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($messages); ?> Messages</span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 border-b font-medium">Date & Time</th>
                    <th class="px-6 py-4 border-b font-medium">Phone Number</th>
                    <th class="px-6 py-4 border-b font-medium">Message Body</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($messages as $msg): ?>
                <tr class="hover:bg-blue-50 transition duration-150">
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap align-top">
                        <?php echo date('M d, Y', strtotime($msg['created_at'])); ?>
                        <br>
                        <span class="text-xs text-gray-400"><?php echo date('h:i A', strtotime($msg['created_at'])); ?></span>
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-800 align-top">
                        <div class="flex items-center gap-2">
                             <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                             <a href="tel:<?php echo htmlspecialchars($msg['phone']); ?>" class="hover:text-blue-600"><?php echo htmlspecialchars($msg['phone']); ?></a>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700 leading-relaxed align-top">
                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?>
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <svg class="h-12 w-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <span class="text-base font-medium">No messages yet</span>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
