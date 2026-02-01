<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle status updates if any (BEFORE any output)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    if (csrf_verify()) {
        $stmt = $pdo->prepare("UPDATE package_orders SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $_POST['order_id']]);
    }
    // Redirect to avoid resubmission
    header("Location: orders.php");
    exit();
}

require_once 'includes/header.php';

// Fetch orders
$stmt = $pdo->query("SELECT * FROM package_orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();
?>

        <div class="p-6"> <!-- Adjusted padding to match dashboard -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Package Orders</h1>
                    <p class="text-sm text-gray-500">Manage new connection requests</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Customer Info</th>
                                <th class="px-6 py-4">Package Details</th>
                                <th class="px-6 py-4">Location/Address</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('M d, Y, h:i A', strtotime($order['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                    <div class="text-xs text-blue-600"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?php echo htmlspecialchars($order['package_name']); ?>
                                    </span>
                                    <div class="mt-1 text-sm font-bold text-gray-700">৳<?php echo htmlspecialchars($order['package_price']); ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                                    <div class="font-semibold text-gray-700"><?php echo htmlspecialchars($order['location']); ?></div>
                                    <div class="truncate" title="<?php echo htmlspecialchars($order['customer_address']); ?>">
                                        <?php echo htmlspecialchars($order['customer_address']); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                    $status_colors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'contacted' => 'bg-blue-100 text-blue-800',
                                        'connected' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800'
                                    ];
                                    $color_class = $status_colors[$order['status']] ?? 'bg-gray-100 text-gray-800';
                                    ?>
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full uppercase <?php echo $color_class; ?>">
                                        <?php echo htmlspecialchars($order['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form method="POST" class="inline-block">
                                        <?php csrf_field(); ?>
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 cursor-pointer p-1 bg-gray-50">
                                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="contacted" <?php echo $order['status'] == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                            <option value="connected" <?php echo $order['status'] == 'connected' ? 'selected' : ''; ?>>Connected</option>
                                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No orders found.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

<?php require_once 'includes/footer.php'; ?>
