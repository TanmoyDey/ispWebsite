<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch packages
try {
    $packages = $pdo->query("SELECT * FROM packages ORDER BY display_order ASC")->fetchAll();
} catch (PDOException $e) {
    $packages = [];
}
?>

    <?php
    $bgStyle = "";
    if (!empty($settings['packages_bg_path']) && file_exists($settings['packages_bg_path'])) {
         $bgStyle = "background: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)), url('" . htmlspecialchars($settings['packages_bg_path']) . "');";
    } else {
        // Default BG
        $bgStyle = "background: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)), url('https://images.unsplash.com/photo-1551703599-6b3e8379aa8b?auto=format&fit=crop&w=1350&q=80');";
    }
    $bgStyle .= " background-size: cover; background-position: center;";
    ?>

    <header class="py-20 text-center text-white" style="<?php echo $bgStyle; ?>">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-4"><?php echo htmlspecialchars($settings['packages_title'] ?? 'আমাদের সুপার-ফাস্ট প্যাকেজসমূহ'); ?></h2>
        <p class="text-lg opacity-80 max-w-2xl mx-auto px-4"><?php echo htmlspecialchars($settings['packages_subtitle'] ?? 'আপনার বাসা বা অফিসের জন্য বেছে নিন সবচেয়ে সাশ্রয়ী এবং উচ্চগতির ইন্টারনেট সংযোগ।'); ?></p>
    </header>

    <section class="py-20 container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            
            <?php foreach ($packages as $pkg): 
                $features = explode(',', $pkg['features']);
                $isPopular = $pkg['is_popular'];
                
                // Parse speed if possible to style number differently
                $speedVal = $pkg['speed'];
                $speedUnit = '';
                if (preg_match('/(\d+)\s*(.*)/', $pkg['speed'], $matches)) {
                    $speedVal = $matches[1];
                    $speedUnit = $matches[2];
                }
            ?>

            <?php if ($isPopular): ?>
                <!-- Popular (Gold) Card -->
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-yellow-500 transform md:-translate-y-4 z-10 hover:shadow-2xl transition-all duration-300">
                    <div class="bg-yellow-500 p-2 text-center text-blue-900 font-bold text-xs uppercase tracking-widest">সবচেয়ে জনপ্রিয়</div>
                    <div class="p-6 text-center border-b bg-yellow-50">
                        <h3 class="text-xl font-bold text-yellow-700 uppercase"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                        <p class="text-6xl font-black text-blue-900 mt-2"><?php echo htmlspecialchars($speedVal); ?> <span class="text-xl font-normal"><?php echo htmlspecialchars($speedUnit); ?></span></p>
                    </div>
                    <div class="p-8">
                        <ul class="space-y-4 text-gray-600 mb-8 font-semibold">
                            <?php foreach ($features as $feature): ?>
                                <li class="flex items-center">🚀 <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-900 mb-6">৳<?php echo number_format($pkg['price']); ?> <span class="text-sm font-normal text-gray-400">/ মাস</span></p>
                            <a href="https://ebill.bolbd.net/ClientRegistration/SignUp" class="block bg-yellow-500 text-blue-900 font-bold py-3 rounded-xl hover:bg-yellow-600 transition shadow-lg">সংযোগ নিন</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Standard Card -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300">
                    <div class="bg-slate-100 p-6 text-center border-b">
                        <h3 class="text-xl font-bold text-slate-600 uppercase"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                        <p class="text-5xl font-black text-blue-900 mt-2"><?php echo htmlspecialchars($speedVal); ?> <span class="text-xl font-normal"><?php echo htmlspecialchars($speedUnit); ?></span></p>
                    </div>
                    <div class="p-8">
                        <ul class="space-y-4 text-gray-600 mb-8">
                            <?php foreach ($features as $feature): ?>
                                <li class="flex items-center">✅ <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-900 mb-6">৳<?php echo number_format($pkg['price']); ?> <span class="text-sm font-normal text-gray-400">/ মাস</span></p>
                            <a href="https://ebill.bolbd.net/ClientRegistration/SignUp" class="block bg-blue-900 text-white font-bold py-3 rounded-xl hover:bg-blue-800 transition">সংযোগ নিন</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php endforeach; ?>

            <?php if (empty($packages)): ?>
                <div class="col-span-3 text-center py-12 text-gray-500">
                    <p class="text-xl">No packages available at the moment.</p>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <section class="bg-blue-50 py-10 px-4">
        <div class="max-w-3xl mx-auto text-center border-2 border-dashed border-blue-200 p-6 rounded-2xl">
            <h4 class="font-bold text-blue-900 mb-2 underline">বিশেষ তথ্য:</h4>
            <p class="text-sm text-gray-600 leading-relaxed">
                আমাদের প্রতিটি প্যাকেজের সাথে পাচ্ছেন ২৪ ঘণ্টা টেকনিক্যাল সাপোর্ট। আমরা আমাদের নেটওয়ার্কে ব্যবহার করি আধুনিক ফাইবার অপটিক প্রযুক্তি যা আপনার ইন্টারনেটের স্থায়ীত্ব নিশ্চিত করে। সংযোগ নেওয়ার জন্য আমাদের কল করুন অথবা সরাসরি রেজিস্ট্রেশন করুন।
            </p>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
