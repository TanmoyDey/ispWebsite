<?php
require_once 'config.php';
require_once 'includes/header.php';

$pageTitle = 'শর্তাবলী';
$pageSubtitle = 'বায়েজিদ অনলাইনের সেবা ব্যবহারের শর্তাবলী। সেবা নেওয়ার আগে অনুগ্রহ করে এই শর্তগুলো পড়ে নিন।';
$content = '';

try {
    $stmt = $pdo->prepare("SELECT hero_title, hero_subtitle, content FROM legal_pages WHERE page_key = 'terms' LIMIT 1");
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row) {
        $pageTitle = $row['hero_title'] ?: $pageTitle;
        $pageSubtitle = $row['hero_subtitle'] ?: $pageSubtitle;
        $content = $row['content'] ?: $content;
    }
} catch (PDOException $e) {
    // use defaults
}

if (empty($content)) {
    $content = '<div><h2 class="text-xl font-bold text-gray-800 mb-2 border-l-4 border-blue-600 pl-3">১. সেবার স্বীকৃতি</h2><p>আমাদের সেবা ব্যবহারের মাধ্যমে আপনি এই শর্তাবলীর প্রতি সম্মতি জানাচ্ছেন।</p></div><div class="mt-6"><h2 class="text-xl font-bold text-gray-800 mb-2 border-l-4 border-blue-600 pl-3">২. সেবা ও প্যাকেজ</h2><p>প্যাকেজের গতি, মূল্য ও বৈশিষ্ট্য ওয়েবসাইটে প্রদর্শিত তথ্য অনুযায়ী প্রযোজ্য।</p></div><div class="mt-6"><h2 class="text-xl font-bold text-gray-800 mb-2 border-l-4 border-blue-600 pl-3">৩. বিল ও পেমেন্ট</h2><p>মাসিক বিল নির্ধারিত তারিখের মধ্যে পরিশোধ করতে হবে।</p></div><div class="mt-6"><h2 class="text-xl font-bold text-gray-800 mb-2 border-l-4 border-blue-600 pl-3">৪. যোগাযোগ</h2><p>শর্তাবলী সংক্রান্ত প্রশ্নের জন্য আমাদের সাথে যোগাযোগ করুন।</p></div>';
}
?>
<style>.hero-terms { background-size: cover; background-position: center; overflow: hidden; }</style>

<!-- Hero Section – কার্ভ ডিজাইন (privacy.php এর মতো) -->
<header class="hero-terms relative py-20 sm:py-24 text-center text-white min-h-[280px] flex flex-col items-center justify-center" style="background: linear-gradient(145deg, #0f172a 0%, #1e40af 25%, #2563eb 50%, #6366f1 75%, #7c3aed 100%);">
    <div class="absolute inset-0 opacity-[0.12]" style="background-image: url('https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;"></div>
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-400/15 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-indigo-300/10 blur-3xl"></div>
    </div>
    <div class="relative z-10 px-4 container mx-auto">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-4 drop-shadow-sm"><?php echo htmlspecialchars($pageTitle); ?></h1>
        <p class="text-base sm:text-lg text-white/90 max-w-2xl mx-auto"><?php echo htmlspecialchars($pageSubtitle); ?></p>
    </div>
    <!-- নিচের কার্ভ – সাদা/কনটেন্ট সেকশনে ট্রানজিশন -->
    <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none" style="margin-bottom: -1px;">
        <svg class="w-full block h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 100V55Q360 5 720 55T1440 55V100H0Z" fill="#f9fafb"/>
        </svg>
    </div>
</header>

<!-- Content Section (Admin থেকে ডায়নামিক) -->
<section class="py-12 sm:py-20 bg-gray-50 overflow-x-hidden">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-10 text-gray-700 leading-relaxed space-y-6">
            <p class="text-sm text-gray-500">সর্বশেষ আপডেট: <?php echo date('d F Y'); ?></p>
            <div class="prose max-w-none">
                <?php echo $content; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
