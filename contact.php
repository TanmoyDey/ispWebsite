<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch contact settings from site_settings
$contactSettings = $settings; // Already loaded in config.php

$contactHeroImg = !empty($contactSettings['contact_hero_bg_path']) && file_exists($contactSettings['contact_hero_bg_path'])
    ? $contactSettings['contact_hero_bg_path']
    : 'https://images.unsplash.com/photo-1523966211575-eb4a01e7dd51?auto=format&fit=crop&w=1350&q=80';
?>

    <style>
        .contact-hero { background-size: cover; background-position: center; overflow: hidden; }
    </style>

    <header class="contact-hero relative py-20 sm:py-24 text-center text-white min-h-[320px] flex flex-col items-center justify-center" style="background: linear-gradient(145deg, #0f172a 0%, #1e40af 25%, #2563eb 50%, #6366f1 75%, #7c3aed 100%);">
        <!-- ব্যাকগ্রাউন্ড ইমেজ (ঐচ্ছিক ওভারলে) -->
        <div class="absolute inset-0 opacity-[0.12]" style="background-image: url('<?php echo htmlspecialchars($contactHeroImg); ?>'); background-size: cover; background-position: center;"></div>
        <!-- ডেকোরেটিভ ব্লব -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-400/15 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-indigo-300/10 blur-3xl"></div>
        </div>
        <div class="relative z-10 px-4">
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-sm italic">
                <?php echo htmlspecialchars($contactSettings['contact_hero_title'] ?? 'আমাদের সাথে যোগাযোগ করুন'); ?>
            </h2>
            <p class="text-lg sm:text-xl text-white/90 max-w-2xl mx-auto">
                <?php echo htmlspecialchars($contactSettings['contact_hero_subtitle'] ?? 'যেকোনো প্রশ্ন, নতুন সংযোগ অথবা টেকনিক্যাল সাপোর্টের জন্য আমরা ২৪/৭ আপনার পাশে আছি।'); ?>
            </p>
        </div>
        <!-- নিচের কার্ভ – সাদা সেকশনে ট্রানজিশন -->
        <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none" style="margin-bottom: -1px;">
            <svg class="w-full h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 100V55Q360 5 720 55T1440 55V100H0Z" fill="white"/>
                <path d="M0 100V70Q360 30 720 70T1440 70V100H0Z" fill="white" opacity="0.9"/>
            </svg>
        </div>
    </header>

<!-- Contact Info Cards -->
<section class="py-16 container mx-auto px-4">
    <div class="grid md:grid-cols-3 gap-8 mb-16">
        <!-- Office -->
        <div class="bg-white p-8 rounded-2xl shadow-lg text-center border-t-4 border-blue-600">
            <div class="text-4xl mb-4 text-blue-600">
                <?php echo $contactSettings['office_icon'] ?? '📍'; ?>
            </div>
            <h3 class="text-xl font-bold mb-2">আমাদের অফিস</h3>
            <p class="text-gray-600">
                <?php echo nl2br(htmlspecialchars($contactSettings['office_address'] ?? 'মুন্সেফ বাজার, পটিয়া, চট্টগ্রাম, বাংলাদেশ।')); ?>
            </p>
        </div>

        <!-- Helpline -->
        <div class="bg-white p-8 rounded-2xl shadow-lg text-center border-t-4 border-yellow-500">
            <div class="text-4xl mb-4 text-yellow-500">
                <?php echo $contactSettings['helpline_icon'] ?? '📞'; ?>
            </div>
            <h3 class="text-xl font-bold mb-2">হেল্পলাইন</h3>
            <p class="text-gray-600 font-bold">
                <?php echo htmlspecialchars($contactSettings['helpline_phone'] ?? '01979-677779'); ?>
            </p>
            <p class="text-xs text-gray-400 mt-1">
                <?php echo htmlspecialchars($contactSettings['helpline_hours'] ?? 'সকাল ৯টা - রাত ১০টা'); ?>
            </p>
        </div>

        <!-- Email -->
        <div class="bg-white p-8 rounded-2xl shadow-lg text-center border-t-4 border-blue-600">
            <div class="text-4xl mb-4 text-blue-600">
                <?php echo $contactSettings['contact_email_icon'] ?? '📧'; ?>
            </div>
            <h3 class="text-xl font-bold mb-2">ইমেইল করুন</h3>
            <p class="text-gray-600 italic font-semibold">
                <?php echo htmlspecialchars($contactSettings['contact_email'] ?? 'info@baizidonline.com'); ?>
            </p>
            <p class="text-xs text-gray-400 mt-1">
                <?php echo htmlspecialchars($contactSettings['contact_email_subtitle'] ?? 'সবসময় উত্তর পাবেন'); ?>
            </p>
        </div>
    </div>

    <!-- Contact Form and Map -->
    <div class="grid md:grid-cols-2 gap-12 items-start">
        <!-- Contact Form -->
        <div class="p-8 md:p-12 rounded-3xl shadow-2xl text-white" style="background-color: <?php echo htmlspecialchars($contactSettings['contact_form_bg_color'] ?? '#1e3a8a'); ?>">
            <h3 class="text-3xl font-bold mb-6">বার্তা পাঠান</h3>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-500 p-4 rounded-lg mb-6">
                    ✅ আপনার মেসেজ সফলভাবে পাঠানো হয়েছে! আমরা শীঘ্রই যোগাযোগ করব।
                </div>
            <?php endif; ?>

            <form action="process_contact.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm mb-2 opacity-80">আপনার নাম</label>
                    <input type="text" name="name" required placeholder="পুরো নাম লিখুন" class="w-full p-4 rounded-xl border border-opacity-30 focus:outline-none focus:border-yellow-400 transition text-gray-900 placeholder-gray-400">
                </div>
                <div>
                    <label class="block text-sm mb-2 opacity-80">মোবাইল নম্বর</label>
                    <input type="text" name="phone" required placeholder="০১৭XXXXXXXX" class="w-full p-4 rounded-xl border border-opacity-30 focus:outline-none focus:border-yellow-400 transition text-gray-900 placeholder-gray-400">
                </div>
                <div>
                    <label class="block text-sm mb-2 opacity-80">ইমেইল (ঐচ্ছিক)</label>
                    <input type="email" name="email" placeholder="your@email.com" class="w-full p-4 rounded-xl border border-opacity-30 focus:outline-none focus:border-yellow-400 transition text-gray-900 placeholder-gray-400">
                </div>
                <div>
                    <label class="block text-sm mb-2 opacity-80">বিস্তারিত লিখুন</label>
                    <textarea name="message" required placeholder="কিভাবে সাহায্য করতে পারি?" class="w-full p-4 h-32 rounded-xl border border-opacity-30 focus:outline-none focus:border-yellow-400 transition text-gray-900 placeholder-gray-400"></textarea>
                </div>
                <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-black py-4 rounded-xl text-lg shadow-xl transition transform active:scale-95">
                    মেসেজ পাঠান 🚀
                </button>
            </form>
        </div>

        <!-- Google Map -->
        <div class="h-full">
            <h3 class="text-2xl font-bold text-blue-900 mb-6 flex items-center">
                <span class="mr-2">🗺️</span> ম্যাপে আমাদের অবস্থান
            </h3>
            <div class="bg-gray-300 rounded-3xl overflow-hidden shadow-lg h-[400px] md:h-[580px]">
                <iframe 
                    src="<?php echo htmlspecialchars($contactSettings['google_maps_embed_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14774.453372270923!2d91.9701192!3d22.2167664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30ad18536f6d0a79%3A0xc665e06248386f7b!2sMunsef%20Bazar%2C%20Patiya!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd'); ?>" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
