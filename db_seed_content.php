<?php
require_once 'config.php';

// Helper function to insert/update page
function seedPage($pdo, $title, $slug, $content) {
    // Check if exists
    $stmt = $pdo->prepare("SELECT id FROM pages WHERE slug = ?");
    $stmt->execute([$slug]);
    $exists = $stmt->fetch();

    if ($exists) {
        // Update content (optional, but good for reset/dev)
        $stmt = $pdo->prepare("UPDATE pages SET title = ?, content = ? WHERE slug = ?");
        $stmt->execute([$title, $content, $slug]);
        echo "Updated page: $title ($slug)\n";
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO pages (title, slug, content, status) VALUES (?, ?, ?, 'active')");
        $stmt->execute([$title, $slug, $content]);
        echo "Created page: $title ($slug)\n";
    }
}

// 1. About Us Content
$aboutContent = <<<EOT
    <header class="py-24 text-center text-white" style="background: linear-gradient(rgba(30, 58, 138, 0.9), rgba(30, 58, 138, 0.9)), url('https://images.unsplash.com/photo-1551703599-6b3e8379aa8b?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
        <h2 class="text-5xl font-bold mb-4">আমাদের সম্পর্কে জানুন</h2>
        <p class="text-xl max-w-2xl mx-auto px-4 font-light">আপনার এলাকার সবচেয়ে দ্রুততম এবং নির্ভরযোগ্য ইন্টারনেট সেবা প্রদানকারী প্রতিষ্ঠান।</p>
    </header>

    <section id="about" class="py-20 container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <img src="img/isp.jpg" alt="ISP Server" class="rounded-2xl shadow-2xl" onerror="this.src='https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1350&q=80'">
                <div class="absolute -bottom-6 -right-6 bg-yellow-500 p-6 rounded-xl hidden md:block">
                    <p class="text-4xl font-bold text-blue-900">৫+</p>
                    <p class="font-bold">বছরের অভিজ্ঞতা</p>
                </div>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-blue-900 mb-6 underline decoration-yellow-500 underline-offset-8">আমরা কারা?</h3>
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    একটি আধুনিক ইন্টারনেট সার্ভিস প্রোভাইডার। আমরা শুধু ইন্টারনেট সংযোগই দেই না, বরং আমরা আপনার বিনোদন, শিক্ষা এবং ব্যবসার জন্য একটি শক্তিশালী ডিজিটাল মাধ্যম নিশ্চিত করি। আমাদের রয়েছে উন্নত মানের ফাইবার অপটিক নেটওয়ার্ক যা আপনাকে দিবে বাফারলেস ব্রাউজিং-এর নিশ্চয়তা।
                </p>
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    আমাদের লক্ষ্য হলো প্রতিটি ঘরে ঘরে সাশ্রয়ী মূল্যে উচ্চগতির ইন্টারনেট পৌঁছে দেওয়া। আমাদের দক্ষ টেকনিক্যাল টিম দিন-রাত ২৪ ঘণ্টা কাজ করে আপনার সংযোগ সচল রাখতে।
                </p>
                
                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="bg-blue-100 p-4 rounded-lg flex items-center space-x-3">
                        <span class="text-2xl">🚀</span>
                        <span class="font-bold text-blue-800">হাই স্পিড গিগাবিট নেটওয়ার্ক</span>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-lg flex items-center space-x-3">
                        <span class="text-2xl">🛠️</span>
                        <span class="font-bold text-blue-800">২৪/৭ কুইক সাপোর্ট</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
EOT;

// 2. Contact Content
// Note: Form usually needs to stay hardcoded for functionality, but the text surrounding it can be dynamic. 
// For simplicity, we will put the entire "Contact Us" text sections in DB, but keep form logic separate if we were doing a partial dynamic system.
// HOWEVER, since the user wants "page gulor content admin theke dynamiclly change", we will put the whole block in DB.
// The form action/method will be preserved in HTML string.
$contactContent = <<<EOT
    <header class="py-20 text-center text-white" style="background: linear-gradient(rgba(30, 58, 138, 0.9), rgba(30, 58, 138, 0.9)), url('https://images.unsplash.com/photo-1523966211575-eb4a01e7dd51?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-4 italic">আমাদের সাথে যোগাযোগ করুন</h2>
        <p class="text-lg opacity-90 max-w-2xl mx-auto px-4">যেকোনো প্রশ্ন, নতুন সংযোগ অথবা টেকনিক্যাল সাপোর্টের জন্য আমরা ২৪/৭ আপনার পাশে আছি।</p>
    </header>

    <section class="py-16 container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-start">
            <div class="bg-blue-900 p-8 md:p-12 rounded-3xl shadow-2xl text-white">
                <h3 class="text-3xl font-bold mb-6">বার্তা পাঠান</h3>
                <form class="space-y-5" action="process_contact.php" method="POST">
                    <div>
                        <label class="block text-sm mb-2 opacity-80">আপনার নাম</label>
                        <input type="text" name="name" placeholder="পুরো নাম লিখুন" required class="w-full p-4 rounded-xl bg-blue-800 border border-blue-700 focus:outline-none focus:border-yellow-400 transition text-white placeholder-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm mb-2 opacity-80">মোবাইল নম্বর</label>
                        <input type="text" name="phone" placeholder="017XXXXXXXX" required class="w-full p-4 rounded-xl bg-blue-800 border border-blue-700 focus:outline-none focus:border-yellow-400 transition text-white placeholder-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm mb-2 opacity-80">বিস্তারিত লিখুন</label>
                        <textarea name="message" placeholder="কিভাবে সাহায্য করতে পারি?" required class="w-full p-4 h-32 rounded-xl bg-blue-800 border border-blue-700 focus:outline-none focus:border-yellow-400 transition text-white placeholder-blue-300"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-black py-4 rounded-xl text-lg shadow-xl transition transform active:scale-95">
                        বার্তা পাঠান 🚀
                    </button>
                </form>
            </div>

            <div class="h-full">
                <h3 class="text-2xl font-bold text-blue-900 mb-6 flex items-center">
                    <span class="mr-2">🗺️</span> ম্যাপে আমাদের অবস্থান
                </h3>
                <div class="bg-gray-300 rounded-3xl overflow-hidden shadow-lg h-[400px] md:h-[580px]">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14774.453372270923!2d91.9701192!3d22.2167664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30ad18536f6d0a79%3A0xc665e06248386f7b!2sMunsef%20Bazar%2C%20Patiya!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
EOT;

// 3. Payment Content
$paymentContent = <<<EOT
<style>
    .bkash-gradient { background: linear-gradient(180deg, #D12053 0%, #e91e63 100%); }
</style>

    <div class="container mx-auto max-w-md py-12 pb-20">
        <div class="bg-white p-6 text-center shadow-sm">
            <img src="https://www.logo.wine/a/logo/BKash/BKash-bKash-Logo.wine.svg" alt="bKash" class="h-20 mx-auto">
            <p class="text-blue-900 font-bold mt-2 text-lg">Internet Bill Payment</p>
        </div>

        <div class="m-4 bg-white rounded-2xl shadow-xl overflow-hidden border-t-8 border-pink-600">
            <div class="p-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-500 font-semibold text-lg">বিকাশ নম্বর (Personal)</span>
                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold animate-pulse">অনলাইন</span>
                </div>
                <h2 class="text-3xl font-extrabold text-gray-800 tracking-wider">01979-677779</h2>
            </div>
            
            <div class="bg-pink-50 p-4 border-t border-dashed border-pink-200">
                <p class="text-sm font-semibold text-pink-800 text-center uppercase tracking-tight">রেফারেন্স হিসেবে আপনার "ইউজার আইডি" দিন</p>
            </div>
        </div>

        <div class="px-4 mt-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center text-lg">
                <span class="bg-pink-600 text-white w-7 h-7 rounded-full flex items-center justify-center text-sm mr-3">?</span>
                পেমেন্ট করার নিয়মাবলী
            </h3>

            <div class="space-y-3">
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-start border-l-4 border-pink-600">
                    <div class="text-pink-600 font-bold mr-4">০১.</div>
                    <div>
                        <p class="font-bold text-gray-800">অ্যাপ ওপেন করুন</p>
                        <p class="text-sm text-gray-500 italic">বিকাশ অ্যাপে ঢুকে 'Send Money' অপশনে ক্লিক করুন।</p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl shadow-sm flex items-start border-l-4 border-pink-600">
                    <div class="text-pink-600 font-bold mr-4">০২.</div>
                    <div>
                        <p class="font-bold text-gray-800">সঠিক নম্বর দিন</p>
                        <p class="text-sm text-gray-500">উপরে দেওয়া <span class="font-bold">01979677779</span> নম্বরটি লিখুন।</p>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl shadow-sm flex items-start border-l-4 border-pink-600">
                    <div class="text-pink-600 font-bold mr-4">০৩.</div>
                    <div>
                        <p class="font-bold text-gray-800">পেমেন্ট কনফার্ম</p>
                        <p class="text-sm text-gray-500">আপনার পিন দিয়ে পেমেন্ট সফল হওয়ার পর স্ক্রিনশট রাখুন।</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
EOT;

// 4. Client Portal Content
$portalContent = <<<EOT
<style>
    .portal-card {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    }
</style>

    <header class="h-[400px] flex items-center justify-center text-center text-white" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
        <div class="px-4">
            <h2 class="text-4xl md:text-6xl font-bold mb-4">ডিজিটাল সেবা এখন হাতের নাগালে</h2>
            <p class="text-xl md:text-2xl mb-8 font-light">আপনার গতির সাথী।</p>
        </div>
    </header>

    <section id="client-portal" class="py-20 container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="portal-card rounded-3xl p-10 md:p-16 text-center text-white shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-yellow-500 opacity-20 rounded-full"></div>
                
                <div class="relative z-10">
                    <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <span class="text-4xl">👤</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 italic">অনলাইন সেলফ কেয়ার পোর্টাল</h2>
                    <p class="text-lg md:text-xl mb-10 text-blue-100">
                        আপনার ইন্টারনেট বিল পরিশোধ করুন, নতুন কানেকশনের জন্য রেজিস্ট্রেশন করুন 
                        অথবা বর্তমান প্যাকেজ আপগ্রেড করুন খুব সহজেই।
                    </p>
                    
                    <div class="flex flex-col md:flex-row justify-center gap-4">
                        <a href="https://ebill.bolbd.net/ClientRegistration/SignUp" target="_blank" 
                           class="bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-extrabold py-4 px-10 rounded-xl text-xl shadow-lg transition transform hover:-translate-y-1">
                            নতুন রেজিস্ট্রেশন করুন
                        </a>
                        <a href="https://ebill.bolbd.net/" target="_blank" 
                           class="bg-white hover:bg-gray-100 text-blue-900 font-extrabold py-4 px-10 rounded-xl text-xl shadow-lg transition transform hover:-translate-y-1">
                            সরাসরি লগইন
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
EOT;


seedPage($pdo, 'About Us', 'about', $aboutContent);
seedPage($pdo, 'Contact Us', 'contact', $contactContent);
seedPage($pdo, 'Bill Payment', 'payment', $paymentContent);
seedPage($pdo, 'Client Portal', 'client-portal', $portalContent);

echo "All pages seeded successfully!";
?>
