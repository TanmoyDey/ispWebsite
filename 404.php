<?php
require_once 'config.php';
http_response_code(404);
$navbarColor = $settings['navbar_color'] ?? '#1e3a8a';
$siteName = htmlspecialchars($settings['site_name'] ?? 'বায়েজিদ অনলাইন');
$headingColor = $settings['heading_text_color'] ?? '#1f2937';
$fontFamily = $settings['site_font'] ?? 'Hind Siliguri';
include 'includes/header.php';
?>

<section class="min-h-[70vh] flex items-center justify-center px-4 py-16 bg-gradient-to-b from-slate-50 to-white">
    <div class="container mx-auto text-center max-w-2xl">
        <!-- Big 404 -->
        <div class="relative inline-block mb-6">
            <span class="text-[10rem] sm:text-[14rem] font-black leading-none select-none opacity-10" style="color: <?php echo htmlspecialchars($navbarColor); ?>;">404</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-bold mb-4" style="color: <?php echo htmlspecialchars($headingColor); ?>;">পেজটি পাওয়া যাচ্ছে না</h1>
        <p class="text-gray-600 text-lg mb-8">আপনি যে লিঙ্কে গেছেন সেটি হয়তো সরিয়ে দেওয়া হয়েছে, ঠিকানা ভুল অথবা পেজটি অস্থায়ীভাবে বন্ধ।</p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="index.php" class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold py-3 px-8 rounded-full text-lg shadow-lg transition transform hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                হোমপেজে যান
            </a>
            <a href="contact.php" class="inline-flex items-center gap-2 border-2 border-gray-300 hover:border-yellow-500 text-gray-700 hover:text-yellow-600 font-semibold py-3 px-8 rounded-full text-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                যোগাযোগ করুন
            </a>
        </div>

        <!-- Quick links -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-sm text-gray-500 mb-3">দরকারি লিঙ্ক</p>
            <div class="flex flex-wrap justify-center gap-4 text-sm">
                <a href="packages.php" class="text-blue-600 hover:text-yellow-600 font-medium">প্যাকেজ</a>
                <a href="offers.php" class="text-blue-600 hover:text-yellow-600 font-medium">অফার</a>
                <a href="package.php" class="text-blue-600 hover:text-yellow-600 font-medium">প্যাকেজসমূহ</a>
                <a href="about.php" class="text-blue-600 hover:text-yellow-600 font-medium">আমাদের সম্পর্কে</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
