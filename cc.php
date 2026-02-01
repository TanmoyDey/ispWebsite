<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch client portal settings
$stmt = $pdo->query("SELECT * FROM client_portal_settings WHERE id=1");
$portal = $stmt->fetch();

// Fetch active features
$stmt = $pdo->query("SELECT * FROM client_portal_features WHERE is_active=1 ORDER BY display_order ASC");
$features = $stmt->fetchAll();

// Fetch active FAQs
$stmt = $pdo->query("SELECT * FROM client_portal_faqs WHERE is_active=1 ORDER BY display_order ASC");
$faqs = $stmt->fetchAll();

$heroBgImg = 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1350&q=80';
if (!empty($portal['hero_bg_path']) && file_exists($portal['hero_bg_path'])) {
    $heroBgImg = htmlspecialchars($portal['hero_bg_path']);
}
?>

<style>
    .hero-portal { background-size: cover; background-position: center; overflow: hidden; }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    .faq-answer.active {
        max-height: 500px;
    }
</style>

<!-- Hero Section – কার্ভ ডিজাইন (privacy/terms এর মতো) -->
<header class="hero-portal relative py-20 sm:py-24 text-center text-white min-h-[280px] flex flex-col items-center justify-center" style="background: linear-gradient(145deg, #0f172a 0%, #1e40af 25%, #2563eb 50%, #6366f1 75%, #7c3aed 100%);">
    <div class="absolute inset-0 opacity-[0.12]" style="background-image: url('<?php echo $heroBgImg; ?>'); background-size: cover; background-position: center;"></div>
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-400/15 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-indigo-300/10 blur-3xl"></div>
    </div>
    <div class="relative z-10 px-4 container mx-auto">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-4 drop-shadow-sm">
            <?php echo htmlspecialchars($portal['hero_title'] ?? 'ডিজিটাল সেবা এখন হাতের নাগালে'); ?>
        </h1>
        <p class="text-base sm:text-lg text-white/90 max-w-2xl mx-auto">
            <?php echo htmlspecialchars($portal['hero_subtitle'] ?? 'বাইজিদ অনলাইন - আপনার গতির সাথী।'); ?>
        </p>
    </div>
    <!-- নিচের কার্ভ – সাদা/কনটেন্ট সেকশনে ট্রানজিশন -->
    <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none" style="margin-bottom: -1px;">
        <svg class="w-full block h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 100V55Q360 5 720 55T1440 55V100H0Z" fill="#f9fafb"/>
        </svg>
    </div>
</header>

<!-- Portal Card Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            <!-- Main Portal Card -->
            <div class="bg-gradient-to-br from-blue-900 to-blue-700 rounded-3xl p-10 md:p-16 text-center text-white shadow-2xl mb-12">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <span class="text-4xl">👤</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold mb-6 italic">
                    <?php echo htmlspecialchars($portal['portal_card_title'] ?? 'অনলাইন সেলফ কেয়ার পোর্টাল'); ?>
                </h2>
                <p class="text-lg md:text-xl mb-10 text-blue-100 max-w-2xl mx-auto">
                    <?php echo htmlspecialchars($portal['portal_card_description'] ?? ''); ?>
                </p>
                
                <!-- Service Buttons Grid -->
                <div class="grid md:grid-cols-2 gap-4 max-w-3xl mx-auto">
                    <a href="<?php echo htmlspecialchars($portal['registration_url'] ?? '#'); ?>" target="_blank" 
                       class="bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-extrabold py-4 px-8 rounded-xl text-lg shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        <span class="text-2xl">📝</span>
                        <span>নতুন রেজিস্ট্রেশন</span>
                    </a>
                    <a href="<?php echo htmlspecialchars($portal['login_url'] ?? '#'); ?>" target="_blank" 
                       class="bg-white hover:bg-gray-100 text-blue-900 font-extrabold py-4 px-8 rounded-xl text-lg shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        <span class="text-2xl">🔐</span>
                        <span>সরাসরি লগইন</span>
                    </a>
                    <a href="<?php echo htmlspecialchars($portal['payment_url'] ?? '#'); ?>" target="_blank" 
                       class="bg-green-500 hover:bg-green-400 text-white font-extrabold py-4 px-8 rounded-xl text-lg shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        <span class="text-2xl">💳</span>
                        <span>বিল পরিশোধ</span>
                    </a>
                    <a href="<?php echo htmlspecialchars($portal['support_url'] ?? '#'); ?>" 
                       class="bg-purple-500 hover:bg-purple-400 text-white font-extrabold py-4 px-8 rounded-xl text-lg shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        <span class="text-2xl">📞</span>
                        <span>সাপোর্ট</span>
                    </a>
                </div>
                
                <p class="mt-8 text-sm text-blue-200">
                    * বাটনে ক্লিক করলে আপনাকে আমাদের নিরাপদ পোর্টালে নিয়ে যাওয়া হবে।
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<?php if ($portal['show_statistics']): ?>
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center">
                <div class="text-5xl font-black text-blue-900 mb-2">
                    <?php echo number_format($portal['total_users_display'] ?? 0); ?>+
                </div>
                <p class="text-gray-600 text-lg font-semibold">মোট ব্যবহারকারী</p>
            </div>
            <div class="text-center">
                <div class="text-5xl font-black text-green-600 mb-2">
                    <?php echo number_format($portal['active_connections_display'] ?? 0); ?>+
                </div>
                <p class="text-gray-600 text-lg font-semibold">সক্রিয় সংযোগ</p>
            </div>
            <div class="text-center">
                <div class="text-5xl font-black text-purple-600 mb-2">
                    <?php echo htmlspecialchars($portal['support_response_time'] ?? '২৪ ঘন্টা'); ?>
                </div>
                <p class="text-gray-600 text-lg font-semibold">সাপোর্ট রেসপন্স</p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Features Section -->
<?php if (count($features) > 0): ?>
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-blue-900">
            কেন আমাদের ক্লায়েন্ট পোর্টাল ব্যবহার করবেন?
        </h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <?php foreach ($features as $feature): ?>
            <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                <div class="text-5xl mb-4"><?php echo $feature['icon']; ?></div>
                <h3 class="text-xl font-bold mb-2 text-blue-900">
                    <?php echo htmlspecialchars($feature['title']); ?>
                </h3>
                <p class="text-gray-600">
                    <?php echo htmlspecialchars($feature['description']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ Section -->
<?php if (count($faqs) > 0): ?>
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-blue-900">
            সচরাচর জিজ্ঞাসা (FAQ)
        </h2>
        <div class="max-w-3xl mx-auto space-y-4">
            <?php foreach ($faqs as $index => $faq): ?>
            <div class="bg-gray-50 rounded-xl shadow-md overflow-hidden">
                <button onclick="toggleFaq(<?php echo $index; ?>)" 
                        class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-100 transition">
                    <span class="text-lg font-semibold text-blue-900">
                        <?php echo htmlspecialchars($faq['question']); ?>
                    </span>
                    <svg class="w-6 h-6 text-blue-900 transform transition-transform" id="faq-icon-<?php echo $index; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="faq-answer-<?php echo $index; ?>" class="faq-answer">
                    <div class="p-6 pt-0 text-gray-700 leading-relaxed">
                        <?php echo htmlspecialchars($faq['answer']); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function toggleFaq(index) {
    const answer = document.getElementById('faq-answer-' + index);
    const icon = document.getElementById('faq-icon-' + index);
    
    answer.classList.toggle('active');
    icon.style.transform = answer.classList.contains('active') ? 'rotate(180deg)' : 'rotate(0deg)';
}
</script>

<?php require_once 'includes/footer.php'; ?>