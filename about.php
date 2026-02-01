<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch Dynamic Content
try {
    $stmt = $pdo->prepare("SELECT content FROM pages WHERE slug = 'about'");
    $stmt->execute();
    $page = $stmt->fetch();
    $content = $page ? $page['content'] : '<div class="container mx-auto py-20 text-center">About Us content not found in database.</div>';
    // ডাবল হিরো এড়াতে: কন্টেন্টের প্রথম <header>...</header> ব্লক সরিয়ে দাও (পেজে ইতিমধ্যে হিরো আছে)
    $content = preg_replace('/\s*<header[^>]*>.*?<\/header>\s*/su', '', $content, 1);
} catch (PDOException $e) {
    $content = "Error loading content.";
}
?>

    <style>
        .about-hero { background-size: cover; background-position: center; overflow: hidden; }
    </style>

    <header class="about-hero relative py-20 sm:py-24 text-center text-white min-h-[320px] flex flex-col items-center justify-center" style="background: linear-gradient(145deg, #0f172a 0%, #1e40af 25%, #2563eb 50%, #6366f1 75%, #7c3aed 100%);">
        <!-- ব্যাকগ্রাউন্ড ইমেজ (ঐচ্ছিক ওভারলে) -->
        <div class="absolute inset-0 opacity-[0.12]" style="background-image: url('https://images.unsplash.com/photo-1551703599-6b3e8379aa8b?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;"></div>
        <!-- ডেকোরেটিভ ব্লব -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-400/15 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-indigo-300/10 blur-3xl"></div>
        </div>
        <div class="relative z-10 px-4">
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-sm">আমাদের সম্পর্কে</h2>
            <p class="text-lg sm:text-xl text-white/90 max-w-2xl mx-auto">বায়েজিদ অনলাইন – চট্টগ্রামের নম্বর ১ হাইস্পীড ইন্টারনেট সেবা প্রদানকারী।</p>
        </div>
        <!-- নিচের কার্ভ – সাদা সেকশনে ট্রানজিশন -->
        <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none" style="margin-bottom: -1px;">
            <svg class="w-full h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 100V55Q360 5 720 55T1440 55V100H0Z" fill="white"/>
                <path d="M0 100V70Q360 30 720 70T1440 70V100H0Z" fill="white" opacity="0.9"/>
            </svg>
        </div>
    </header>

<!-- Dynamic Page Content -->
<?php echo $content; ?>

<?php require_once 'includes/footer.php'; ?>
