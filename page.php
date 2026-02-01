<?php
require_once 'config.php';

$slug = $_GET['slug'] ?? '';

try {
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = ? AND status = 'active'");
    $stmt->execute([$slug]);
    $page = $stmt->fetch();
} catch (PDOException $e) {
    $page = null;
}

if (!$page) {
    // 404 Page Not Found (Simple version)
    require_once 'includes/header.php';
    echo '<div class="container mx-auto py-20 text-center text-gray-600"><h1 class="text-4xl font-bold mb-4">404</h1><p>Page not found.</p></div>';
    require_once 'includes/footer.php';
    exit();
}

require_once 'includes/header.php';
?>

<div class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
            <h1 class="text-3xl md:text-4xl font-bold text-blue-900 mb-6 border-b pb-4"><?php echo htmlspecialchars($page['title']); ?></h1>
            
            <div class="prose max-w-none text-gray-700 leading-relaxed">
                <?php 
                    // CAUTION: This echoes raw HTML. In a real production app, you might want to sanitize this,
                    // but for an admin-managed CMS, we assume the admin is trusted.
                    echo $page['content']; 
                ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
