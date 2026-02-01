<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$msg = '';

// Ensure upload dirs exist
$uploadOffers = dirname(__DIR__) . '/uploads/offers';
if (!is_dir($uploadOffers)) {
    @mkdir($uploadOffers, 0755, true);
}

// --- Hero settings (offers_settings) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hero_form'])) {
    if (!csrf_verify()) {
        $msg = 'Invalid security token.';
        header("Location: offers.php?msg=" . urlencode($msg));
        exit();
    }
    $hero_title = $_POST['hero_title'] ?? '';
    $hero_subtitle = $_POST['hero_subtitle'] ?? '';
    $hero_bg_path = $_POST['existing_hero_bg'] ?? null;

    if (isset($_FILES['hero_bg']) && $_FILES['hero_bg']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['hero_bg']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $newname = 'offers_hero_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['hero_bg']['tmp_name'], $uploadOffers . '/' . $newname)) {
                $hero_bg_path = 'uploads/offers/' . $newname;
            }
        }
    }

    try {
        $stmt = $pdo->prepare("UPDATE offers_settings SET hero_title=?, hero_subtitle=?, hero_bg_path=? WHERE id=1");
        $stmt->execute([$hero_title, $hero_subtitle, $hero_bg_path]);
        $msg = 'Hero settings updated!';
    } catch (PDOException $e) {
        $msg = 'Error: ' . $e->getMessage();
    }
    header("Location: offers.php?msg=" . urlencode($msg));
    exit();
}

// --- Offer Delete ---
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM offers WHERE id = ?");
        $stmt->execute([$id]);
        $msg = 'Offer deleted!';
    } catch (PDOException $e) {
        $msg = 'Error deleting.';
    }
    header("Location: offers.php?msg=" . urlencode($msg));
    exit();
}

// --- Offer Add/Edit ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['offer_form'])) {
    if (!csrf_verify()) {
        $msg = 'Invalid security token.';
        header("Location: offers.php?msg=" . urlencode($msg));
        exit();
    }
    $title = $_POST['title'] ?? '';
    $short_description = $_POST['short_description'] ?? '';
    $learn_more_url = $_POST['learn_more_url'] ?? '';
    $display_order = (int) ($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $image_path = $_POST['existing_image'] ?? null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $newname = 'offer_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadOffers . '/' . $newname)) {
                $image_path = 'uploads/offers/' . $newname;
            }
        }
    }

    try {
        if (isset($_POST['id']) && (int) $_POST['id'] > 0) {
            $id = (int) $_POST['id'];
            $stmt = $pdo->prepare("UPDATE offers SET title=?, short_description=?, image_path=?, learn_more_url=?, display_order=?, is_active=? WHERE id=?");
            $stmt->execute([$title, $short_description, $image_path, $learn_more_url, $display_order, $is_active, $id]);
            $msg = 'Offer updated!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO offers (title, short_description, image_path, learn_more_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $short_description, $image_path, $learn_more_url, $display_order, $is_active]);
            $msg = 'Offer added!';
        }
    } catch (PDOException $e) {
        $msg = 'Error: ' . $e->getMessage();
    }
    header("Location: offers.php?msg=" . urlencode($msg));
    exit();
}

// Fetch hero settings
$offersSettings = ['hero_title' => 'বিশেষ অফারসমূহ', 'hero_subtitle' => 'আমাদের এক্সক্লুসিভ অফার এবং প্রমোশন উপভোগ করুন।', 'hero_bg_path' => null];
try {
    $stmt = $pdo->query("SELECT * FROM offers_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $offersSettings = $row;
    }
} catch (PDOException $e) {
    // defaults
}

// Fetch offer for edit
$editOffer = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM offers WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $editOffer = $stmt->fetch();
}

// Fetch all offers
$offers = [];
try {
    $offers = $pdo->query("SELECT * FROM offers ORDER BY display_order ASC")->fetchAll();
} catch (PDOException $e) {
    $offers = [];
}

require_once 'includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Offers</h2>
        <p class="text-sm text-gray-500">Manage Offers page hero and offer cards</p>
    </div>
    <a href="../offers.php" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">View Offers Page</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<!-- Hero Settings -->
<div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h3 class="font-semibold text-gray-700">Offers Page – Hero Section</h3>
    </div>
    <div class="p-6">
        <form action="offers.php" method="POST" enctype="multipart/form-data">
            <?php csrf_field(); ?>
            <input type="hidden" name="hero_form" value="1">
            <input type="hidden" name="existing_hero_bg" value="<?php echo htmlspecialchars($offersSettings['hero_bg_path'] ?? ''); ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Title</label>
                    <input type="text" name="hero_title" value="<?php echo htmlspecialchars($offersSettings['hero_title'] ?? ''); ?>" class="w-full rounded-md border-gray-300 p-2.5 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" value="<?php echo htmlspecialchars($offersSettings['hero_subtitle'] ?? ''); ?>" class="w-full rounded-md border-gray-300 p-2.5 border">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Hero Background Image (optional)</label>
                <?php if (!empty($offersSettings['hero_bg_path']) && file_exists('../' . $offersSettings['hero_bg_path'])): ?>
                    <p class="text-xs text-gray-500 mb-1">Current: <img src="../<?php echo htmlspecialchars($offersSettings['hero_bg_path']); ?>" alt="" class="inline-block w-16 h-10 object-cover rounded"></p>
                <?php endif; ?>
                <input type="file" name="hero_bg" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>
            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700">Update Hero</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    <!-- Add/Edit Offer Form -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-700"><?php echo $editOffer ? 'Edit Offer' : 'Add New Offer'; ?></h3>
            </div>
            <div class="p-6">
                <form action="offers.php" method="POST" enctype="multipart/form-data">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="offer_form" value="1">
                    <?php if ($editOffer): ?>
                        <input type="hidden" name="id" value="<?php echo $editOffer['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($editOffer['image_path'] ?? ''); ?>">
                    <?php endif; ?>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" value="<?php echo $editOffer ? htmlspecialchars($editOffer['title']) : ''; ?>" required class="w-full rounded-md border-gray-300 p-2.5 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
                        <textarea name="short_description" rows="3" class="w-full rounded-md border-gray-300 p-2.5 border"><?php echo $editOffer ? htmlspecialchars($editOffer['short_description']) : ''; ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Learn More URL</label>
                        <input type="url" name="learn_more_url" value="<?php echo $editOffer ? htmlspecialchars($editOffer['learn_more_url']) : ''; ?>" placeholder="https://..." class="w-full rounded-md border-gray-300 p-2.5 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Image (optional)</label>
                        <?php if ($editOffer && !empty($editOffer['image_path']) && file_exists('../' . $editOffer['image_path'])): ?>
                            <p class="mb-1"><img src="../<?php echo htmlspecialchars($editOffer['image_path']); ?>" alt="" class="w-20 h-16 object-cover rounded"></p>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-gray-100">
                    </div>
                    <div class="flex gap-4 mb-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <input type="number" name="display_order" value="<?php echo $editOffer ? (int)$editOffer['display_order'] : 0; ?>" class="w-full rounded-md border-gray-300 p-2.5 border">
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" <?php echo ($editOffer && $editOffer['is_active']) || !$editOffer ? 'checked' : ''; ?> class="rounded border-gray-300">
                                <span class="text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-semibold py-2.5 rounded-md hover:bg-blue-700"><?php echo $editOffer ? 'Update' : 'Add Offer'; ?></button>
                        <?php if ($editOffer): ?>
                            <a href="offers.php" class="bg-gray-200 text-gray-700 font-semibold py-2.5 px-4 rounded-md hover:bg-gray-300 text-center">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Offers List -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">All Offers</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?php echo count($offers); ?> Total</span>
            </div>
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="min-w-full divide-y divide-gray-200" style="min-width: 500px;">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Learn More</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($offers as $o): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-500"><?php echo $o['id']; ?></td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-800"><?php echo htmlspecialchars($o['title']); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?php echo $o['learn_more_url'] ? '✓' : '–'; ?></td>
                            <td class="px-4 py-3 text-sm text-gray-600"><?php echo (int)$o['display_order']; ?></td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 text-xs rounded-full <?php echo $o['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'; ?>"><?php echo $o['is_active'] ? 'Active' : 'Inactive'; ?></span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="offers.php?edit=<?php echo $o['id']; ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <a href="offers.php?delete=<?php echo $o['id']; ?>" onclick="return confirm('Delete this offer?');" class="text-red-600 hover:text-red-800 text-sm font-medium ml-2">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (empty($offers)): ?>
                    <p class="p-6 text-gray-500 text-center">No offers yet. Add one using the form.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
