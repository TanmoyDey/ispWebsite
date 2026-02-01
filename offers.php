<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch offers page hero settings
$offersSettings = ['hero_title' => 'বিশেষ অফারসমূহ', 'hero_subtitle' => 'আমাদের এক্সক্লুসিভ অফার এবং প্রমোশন উপভোগ করুন।', 'hero_bg_path' => null];
try {
    $stmt = $pdo->query("SELECT * FROM offers_settings WHERE id = 1");
    if ($row = $stmt->fetch()) {
        $offersSettings = $row;
    }
} catch (PDOException $e) {
    // use defaults
}

// Fetch active offers (cards)
$offers = [];
try {
    $stmt = $pdo->query("SELECT * FROM offers WHERE is_active = 1 ORDER BY display_order ASC");
    $offers = $stmt->fetchAll();
} catch (PDOException $e) {
    $offers = [];
}

$bgStyle = "background: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)); background-size: cover; background-position: center;";
if (!empty($offersSettings['hero_bg_path']) && file_exists($offersSettings['hero_bg_path'])) {
    $bgStyle = "background: linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.85)), url('" . htmlspecialchars($offersSettings['hero_bg_path']) . "'); background-size: cover; background-position: center;";
} else {
    $bgStyle = "background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #6366f1 100%); background-size: cover; background-position: center;";
}
?>

<!-- Hero Section (same flow as other pages) -->
<header class="py-20 text-center text-white" style="<?php echo $bgStyle; ?>">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4"><?php echo htmlspecialchars($offersSettings['hero_title']); ?></h1>
        <p class="text-lg opacity-90 max-w-2xl mx-auto"><?php echo htmlspecialchars($offersSettings['hero_subtitle']); ?></p>
    </div>
</header>

<!-- Offers Cards Section -->
<section class="py-12 sm:py-20 bg-gray-50 overflow-x-hidden">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8 sm:mb-12">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-2" style="color: <?php echo htmlspecialchars($settings['heading_text_color'] ?? '#1f2937'); ?>;">সকল অফার</h2>
            <div class="h-1.5 w-24 bg-blue-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($offers as $offer): ?>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300 group">
                <?php if (!empty($offer['image_path']) && file_exists($offer['image_path'])): ?>
                    <div class="h-48 overflow-hidden bg-gray-100">
                        <img src="<?php echo htmlspecialchars($offer['image_path']); ?>" alt="<?php echo htmlspecialchars($offer['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                    </div>
                <?php else: ?>
                    <div class="h-48 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                        <span class="text-6xl opacity-80">🎁</span>
                    </div>
                <?php endif; ?>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-3"><?php echo htmlspecialchars($offer['title']); ?></h3>
                    <?php if (!empty($offer['short_description'])): ?>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3"><?php echo nl2br(htmlspecialchars($offer['short_description'])); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($offer['learn_more_url'])): ?>
                        <a href="<?php echo htmlspecialchars($offer['learn_more_url']); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg transition shadow-md">
                            Learn more
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-2 text-gray-400 font-medium py-2.5">Learn more</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($offers)): ?>
            <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                <p class="text-gray-500 text-lg">কোনো অফার এখনো যোগ করা হয়নি। শীঘ্রই আসছে!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
