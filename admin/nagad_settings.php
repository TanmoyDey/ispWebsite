<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nagad_form'])) {
    if (!csrf_verify()) {
        $msg = 'Invalid security token.';
    } else {
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $is_sandbox = isset($_POST['is_sandbox']) ? 1 : 0;
        $merchant_id = trim($_POST['merchant_id'] ?? '');
        $merchant_number = trim($_POST['merchant_number'] ?? '');
        $public_key = trim($_POST['public_key'] ?? '');
        $private_key = trim($_POST['private_key'] ?? '');
        $base_url = trim($_POST['base_url'] ?? '');

        try {
            $stmt = $pdo->prepare("SELECT id FROM nagad_settings WHERE id = 1");
            $stmt->execute();
            if ($stmt->fetch()) {
                $stmt = $pdo->prepare("UPDATE nagad_settings SET is_active=?, is_sandbox=?, merchant_id=?, merchant_number=?, public_key=?, private_key=?, base_url=? WHERE id=1");
                $stmt->execute([$is_active, $is_sandbox, $merchant_id, $merchant_number, $public_key, $private_key, $base_url]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO nagad_settings (id, is_active, is_sandbox, merchant_id, merchant_number, public_key, private_key, base_url) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$is_active, $is_sandbox, $merchant_id, $merchant_number, $public_key, $private_key, $base_url]);
            }
            $msg = 'Nagad সেটিংস সেভ হয়েছে।';
        } catch (PDOException $e) {
            $msg = 'Error: ' . $e->getMessage();
        }
    }
    header("Location: nagad_settings.php?msg=" . urlencode($msg));
    exit();
}

$nagad = ['is_active' => 0, 'is_sandbox' => 1, 'merchant_id' => '', 'merchant_number' => '', 'public_key' => '', 'private_key' => '', 'base_url' => ''];
try {
    $stmt = $pdo->query("SELECT * FROM nagad_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $nagad = $row;
    }
} catch (PDOException $e) {
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Nagad Payment Gateway</h2>
        <p class="text-sm text-gray-500">Nagad মার্চেন্ট অ্যাকাউন্ট থেকে Merchant ID, Merchant Number, Public Key (Nagad), Private Key (মার্চেন্ট) দিয়ে সেট করুন। PEM format।</p>
    </div>
    <a href="../payment.php" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">পেমেন্ট পেজ দেখুন</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden max-w-2xl">
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h3 class="font-semibold text-gray-700">API Credentials (Nagad মার্চেন্ট অনবোর্ডিং থেকে পাবেন)</h3>
    </div>
    <div class="p-6">
        <form action="nagad_settings.php" method="POST" class="space-y-4">
            <?php csrf_field(); ?>
            <input type="hidden" name="nagad_form" value="1">

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="nagad_is_active" value="1" <?php echo !empty($nagad['is_active']) ? 'checked' : ''; ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="nagad_is_active" class="font-medium text-gray-700">Nagad Gateway চালু রাখুন</label>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_sandbox" id="nagad_is_sandbox" value="1" <?php echo !empty($nagad['is_sandbox']) ? 'checked' : ''; ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="nagad_is_sandbox" class="font-medium text-gray-700">স্যান্ডবক্স (টেস্ট মোড)</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Merchant ID</label>
                <input type="text" name="merchant_id" value="<?php echo htmlspecialchars($nagad['merchant_id'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="Nagad থেকে প্রাপ্ত">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Merchant Number (অ্যাকাউন্ট নম্বর)</label>
                <input type="text" name="merchant_number" value="<?php echo htmlspecialchars($nagad['merchant_number'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="Nagad মার্চেন্ট নম্বর">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Public Key (Nagad এর – PEM format)</label>
                <textarea name="public_key" rows="4" class="w-full rounded-md border border-gray-300 p-2.5 font-mono text-sm" placeholder="-----BEGIN PUBLIC KEY-----&#10;...&#10;-----END PUBLIC KEY-----"><?php echo htmlspecialchars($nagad['public_key'] ?? ''); ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Private Key (মার্চেন্ট – PEM format)</label>
                <textarea name="private_key" rows="4" class="w-full rounded-md border border-gray-300 p-2.5 font-mono text-sm" placeholder="-----BEGIN PRIVATE KEY-----&#10;...&#10;-----END PRIVATE KEY-----"><?php echo htmlspecialchars($nagad['private_key'] ?? ''); ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Base URL (খালি রাখলে স্যান্ডবক্স/প্রডাকশন ডিফল্ট)</label>
                <input type="url" name="base_url" value="<?php echo htmlspecialchars($nagad['base_url'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="http://sandbox.mynagad.com:10080/remote-payment-gateway-1.0/api">
            </div>

            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700">সেভ করুন</button>
        </form>
    </div>
</div>

<p class="mt-4 text-sm text-gray-500">Nagad মার্চেন্ট অ্যাকাউন্ট ও API কী পেতে: <a href="https://nagad.com.bd/contact" target="_blank" class="text-blue-600 hover:underline">nagad.com.bd/contact</a>। একবার apply_nagad.php রান করুন।</p>

<?php require_once 'includes/footer.php'; ?>
