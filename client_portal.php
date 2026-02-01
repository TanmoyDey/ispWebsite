<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch Dynamic Content
try {
    $stmt = $pdo->prepare("SELECT content FROM pages WHERE slug = 'client-portal'");
    $stmt->execute();
    $page = $stmt->fetch();
    $content = $page ? $page['content'] : '<div class="container mx-auto py-20 text-center">Content not found.</div>';
} catch (PDOException $e) {
    $content = "Error loading content.";
}
?>

<!-- Dynamic Page Content -->
<?php echo $content; ?>

<?php require_once 'includes/footer.php'; ?>
