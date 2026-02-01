<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bkash_form'])) {
    if (!csrf_verify()) {
        $msg = 'Invalid security token.';
    } else {
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $is_sandbox = isset($_POST['is_sandbox']) ? 1 : 0;
        $app_key = trim($_POST['app_key'] ?? '');
        $app_secret = trim($_POST['app_secret'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $base_url = trim($_POST['base_url'] ?? '');

        if ($is_sandbox && empty($base_url)) {
            $base_url = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta';
        }
        if (!$is_sandbox && empty($base_url)) {
            $base_url = 'https://tokenized.pay.bka.sh/v1.2.0-beta';
        }

        try {
            $stmt = $pdo->prepare("SELECT id FROM bkash_settings WHERE id = 1");
            $stmt->execute();
            if ($stmt->fetch()) {
                $stmt = $pdo->prepare("UPDATE bkash_settings SET is_active=?, is_sandbox=?, app_key=?, app_secret=?, username=?, password=?, base_url=? WHERE id=1");
                $stmt->execute([$is_active, $is_sandbox, $app_key, $app_secret, $username, $password, $base_url]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO bkash_settings (id, is_active, is_sandbox, app_key, app_secret, username, password, base_url) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$is_active, $is_sandbox, $app_key, $app_secret, $username, $password, $base_url]);
            }
            $msg = 'bKash সেটিংস সেভ হয়েছে।';
        } catch (PDOException $e) {
            $msg = 'Error: ' . $e->getMessage();
        }
    }
    header("Location: bkash_settings.php?msg=" . urlencode($msg));
    exit();
}

$bkash = ['is_active' => 0, 'is_sandbox' => 1, 'app_key' => '', 'app_secret' => '', 'username' => '', 'password' => '', 'base_url' => 'https://tokenized.sandbox.bka.sh/v1.2.0-beta'];
try {
    $stmt = $pdo->query("SELECT * FROM bkash_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $bkash = $row;
    }
} catch (PDOException $e) {
    // table may not exist
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">bKash Payment Gateway</h2>
        <p class="text-sm text-gray-500">bKash মার্চেন্ট অ্যাকাউন্ট থেকে পাওয়া App Key, App Secret, Username, Password দিয়ে সেট করুন। স্যান্ডবক্সে টেস্ট করুন।</p>
    </div>
    <a href="../payment.php" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">পেমেন্ট পেজ দেখুন</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden max-w-2xl">
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h3 class="font-semibold text-gray-700">API Credentials (bKash মার্চেন্ট অনবোর্ডিং থেকে পাবেন)</h3>
    </div>
    <div class="p-6">
        <form action="bkash_settings.php" method="POST" class="space-y-4">
            <?php csrf_field(); ?>
            <input type="hidden" name="bkash_form" value="1">

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo !empty($bkash['is_active']) ? 'checked' : ''; ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="font-medium text-gray-700">bKash Gateway চালু রাখুন</label>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_sandbox" id="is_sandbox" value="1" <?php echo !empty($bkash['is_sandbox']) ? 'checked' : ''; ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_sandbox" class="font-medium text-gray-700">স্যান্ডবক্স (টেস্ট মোড)</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">App Key</label>
                <input type="text" name="app_key" value="<?php echo htmlspecialchars($bkash['app_key'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="bKash থেকে প্রাপ্ত App Key">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">App Secret</label>
                <input type="password" name="app_secret" value="<?php echo htmlspecialchars($bkash['app_secret'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="bKash থেকে প্রাপ্ত App Secret">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($bkash['username'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="মার্চেন্ট Username">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" value="<?php echo htmlspecialchars($bkash['password'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="মার্চেন্ট Password">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Base URL (খালি রাখলে স্যান্ডবক্স/প্রডাকশন ডিফল্ট)</label>
                <input type="url" name="base_url" value="<?php echo htmlspecialchars($bkash['base_url'] ?? ''); ?>" class="w-full rounded-md border border-gray-300 p-2.5" placeholder="https://tokenized.sandbox.bka.sh/v1.2.0-beta">
            </div>

            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700">সেভ করুন</button>
        </form>
    </div>
</div>

<p class="mt-4 text-sm text-gray-500">bKash মার্চেন্ট অ্যাকাউন্ট ও API কী পেতে: <a href="https://developer.bka.sh/" target="_blank" class="text-blue-600 hover:underline">developer.bka.sh</a> এবং bKash মার্চেন্ট অনবোর্ডিং করুন।</p>

<?php require_once 'includes/footer.php'; ?>
