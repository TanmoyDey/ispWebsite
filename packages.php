<?php
require_once 'config.php';

// Fetch packages from DB
$stmt = $pdo->query("SELECT * FROM packages ORDER BY price ASC");
$packages = $stmt->fetchAll();

// Fetch coverage areas for modal
$stmt = $pdo->query("SELECT * FROM coverage_areas");
$coverage_areas = $stmt->fetchAll();

include 'includes/header.php';
?>

    <style>
        .packages-hero { background-size: cover; background-position: center; overflow: hidden; }
    </style>

    <header class="packages-hero relative py-20 sm:py-24 text-center text-white min-h-[320px] flex flex-col items-center justify-center" style="background: linear-gradient(145deg, #0f172a 0%, #1e40af 25%, #2563eb 50%, #6366f1 75%, #7c3aed 100%);">
        <!-- ব্যাকগ্রাউন্ড ইমেজ (ঐচ্ছিক ওভারলে) -->
        <div class="absolute inset-0 opacity-[0.12]" style="background-image: url('https://images.unsplash.com/photo-1551703599-6b3e8379aa8b?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;"></div>
        <!-- ডেকোরেটিভ ব্লব -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-400/15 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-indigo-300/10 blur-3xl"></div>
        </div>
        <div class="relative z-10 px-4">
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-sm">আমাদের সুপার-ফাস্ট প্যাকেজসমূহ</h2>
            <p class="text-lg sm:text-xl text-white/90 max-w-2xl mx-auto">আপনার বাসা বা অফিসের জন্য বেছে নিন সবচেয়ে সাশ্রয়ী এবং উচ্চগতির ইন্টারনেট সংযোগ।</p>
        </div>
        <!-- নিচের কার্ভ – সাদা সেকশনে ট্রানজিশন -->
        <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none" style="margin-bottom: -1px;">
            <svg class="w-full h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 100V55Q360 5 720 55T1440 55V100H0Z" fill="white"/>
                <path d="M0 100V70Q360 30 720 70T1440 70V100H0Z" fill="white" opacity="0.9"/>
            </svg>
        </div>
    </header>

    <?php
    // Separate packages by category
    $home_packages = array_filter($packages, function($p) { return $p['category'] !== 'corporate'; });
    $corporate_packages = array_filter($packages, function($p) { return $p['category'] === 'corporate'; });
    ?>

    <!-- Home Packages Section -->
    <section class="py-20 container mx-auto px-4">
        <div class="text-center mb-12">
             <span class="bg-blue-100 text-blue-800 px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wide">হোম প্ল্যান</span>
             <h2 class="text-3xl font-bold mt-2 text-gray-800">হোম প্যাকেজসমূহ</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($home_packages as $pkg): ?>
                <?php if ($pkg['is_popular']): ?>
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-yellow-500 transform md:-translate-y-4 z-10 hover:scale-105 transition-transform duration-300">
                        <div class="bg-yellow-500 p-2 text-center text-blue-900 font-bold text-xs uppercase tracking-widest">সবচেয়ে জনপ্রিয়</div>
                        <div class="p-6 text-center border-b bg-yellow-50">
                            <h3 class="text-xl font-bold text-yellow-700 uppercase"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                            <p class="text-6xl font-black text-blue-900 mt-2"><?php echo htmlspecialchars(str_replace(' Mbps', '', $pkg['speed'])); ?> <span class="text-xl font-normal">Mbps</span></p>
                        </div>
                        <div class="p-8">
                            <ul class="space-y-4 text-gray-600 mb-8 font-semibold">
                                <?php 
                                $features = explode(',', $pkg['features']);
                                foreach ($features as $feature): 
                                ?>
                                    <li class="flex items-center">🚀 <?php echo htmlspecialchars(trim($feature)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="text-center">
                                <p class="text-3xl font-bold text-blue-900 mb-6">৳<?php echo number_format($pkg['price']); ?> <span class="text-sm font-normal text-gray-400">/ মাস</span></p>
                                <button onclick="openOrderModal('<?php echo htmlspecialchars($pkg['name']); ?>', '<?php echo $pkg['price']; ?>')" class="w-full block bg-yellow-500 text-blue-900 font-bold py-3 rounded-xl hover:bg-yellow-600 transition shadow-lg text-center">সংযোগ নিন</button>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300">
                        <div class="bg-slate-100 p-6 text-center border-b">
                            <h3 class="text-xl font-bold text-slate-600 uppercase"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                            <p class="text-5xl font-black text-blue-900 mt-2"><?php echo htmlspecialchars(str_replace(' Mbps', '', $pkg['speed'])); ?> <span class="text-xl font-normal">Mbps</span></p>
                        </div>
                        <div class="p-8">
                            <ul class="space-y-4 text-gray-600 mb-8">
                                <?php 
                                $features = explode(',', $pkg['features']);
                                foreach ($features as $feature): 
                                ?>
                                    <li class="flex items-center">✅ <?php echo htmlspecialchars(trim($feature)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="text-center">
                                <p class="text-3xl font-bold text-blue-900 mb-6">৳<?php echo number_format($pkg['price']); ?> <span class="text-sm font-normal text-gray-400">/ মাস</span></p>
                                <button onclick="openOrderModal('<?php echo htmlspecialchars($pkg['name']); ?>', '<?php echo $pkg['price']; ?>')" class="w-full block bg-blue-900 text-white font-bold py-3 rounded-xl hover:bg-blue-800 transition text-center">সংযোগ নিন</button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($corporate_packages)): ?>
        <!-- Corporate Packages Section -->
        <div class="mt-24 text-center mb-12">
             <span class="bg-purple-100 text-purple-800 px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wide">কর্পোরেট প্ল্যান</span>
             <h2 class="text-3xl font-bold mt-2 text-gray-800">কর্পোরেট প্যাকেজসমূহ</h2>
             <p class="text-gray-500 mt-2">ব্যবসায়িক প্রয়োজনে সেরা গতির নিশ্চয়তা</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($corporate_packages as $pkg): ?>
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 text-white rounded-3xl shadow-2xl overflow-hidden border border-gray-700 hover:scale-105 transition-transform duration-300">
                    <div class="p-6 text-center border-b border-gray-700 bg-gray-900/50">
                        <h3 class="text-xl font-bold text-purple-400 uppercase tracking-widest"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                        <p class="text-5xl font-black text-white mt-2"><?php echo htmlspecialchars(str_replace(' Mbps', '', $pkg['speed'])); ?> <span class="text-xl font-normal text-gray-400">Mbps</span></p>
                    </div>
                    <div class="p-8">
                        <ul class="space-y-4 text-gray-300 mb-8">
                            <?php 
                            $features = explode(',', $pkg['features']);
                            foreach ($features as $feature): 
                            ?>
                                <li class="flex items-center gap-3"><span class="text-purple-500 text-xl">➤</span> <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-white mb-6">৳<?php echo number_format($pkg['price']); ?> <span class="text-sm font-normal text-gray-400">/ মাস</span></p>
                            <button onclick="openOrderModal('<?php echo htmlspecialchars($pkg['name']); ?>', '<?php echo $pkg['price']; ?>')" class="w-full block bg-purple-600 text-white font-bold py-3 rounded-xl hover:bg-purple-700 transition shadow-lg text-center glow-effect">অফারটি নিন</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- Package Comparison Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">প্যাকেজ তুলনা</h2>
                <p class="text-xl text-gray-600">আমাদের সকল প্যাকেজের বিস্তারিত তুলনা নিচে দেওয়া হলো</p>
            </div>

            <?php
            // Fetch comparison features
            $features_stmt = $pdo->query("SELECT * FROM package_features ORDER BY display_order ASC");
            $comparison_features = $features_stmt->fetchAll();
            ?>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300 text-sm md:text-base">
                    <thead>
                        <tr class="bg-blue-900 text-white">
                            <th class="border border-gray-300 px-4 py-3 text-left w-1/4">ফিচার সমূহ</th>
                            <th class="border border-gray-300 px-4 py-3 text-center w-1/5">বেসিক</th>
                            <th class="border border-gray-300 px-4 py-3 text-center w-1/5">স্ট্যান্ডার্ড</th>
                            <th class="border border-gray-300 px-4 py-3 text-center bg-yellow-600 w-1/5">প্রিমিয়াম</th>
                            <th class="border border-gray-300 px-4 py-3 text-center w-1/5">বিজনেস</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($comparison_features as $index => $feature): ?>
                        <tr class="<?php echo $index % 2 == 0 ? 'bg-gray-50' : 'bg-white'; ?> hover:bg-yellow-50 transition-colors">
                            <td class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">
                                <?php echo htmlspecialchars($feature['feature_name']); ?>
                            </td>
                            <td class="border border-gray-300 px-4 py-3 text-center text-gray-600">
                                <?php 
                                $val = strtolower(trim($feature['basic']));
                                if ($val === 'yes') {
                                    echo '<span class="text-green-600 text-xl">✔</span>';
                                } elseif ($val === 'no') {
                                    echo '<span class="text-red-500 text-xl">✘</span>';
                                } else {
                                    echo htmlspecialchars($feature['basic']);
                                }
                                ?>
                            </td>
                            <td class="border border-gray-300 px-4 py-3 text-center text-gray-600">
                                <?php 
                                $val = strtolower(trim($feature['standard']));
                                if ($val === 'yes') {
                                    echo '<span class="text-green-600 text-xl">✔</span>';
                                } elseif ($val === 'no') {
                                    echo '<span class="text-red-500 text-xl">✘</span>';
                                } else {
                                    echo htmlspecialchars($feature['standard']);
                                }
                                ?>
                            </td>
                            <td class="border border-gray-300 px-4 py-3 text-center font-semibold bg-yellow-50 text-gray-800">
                                <?php 
                                $val = strtolower(trim($feature['premium']));
                                if ($val === 'yes') {
                                    echo '<span class="text-green-600 text-xl">✔</span>';
                                } elseif ($val === 'no') {
                                    echo '<span class="text-red-500 text-xl">✘</span>';
                                } else {
                                    echo htmlspecialchars($feature['premium']);
                                }
                                ?>
                            </td>
                            <td class="border border-gray-300 px-4 py-3 text-center text-gray-600">
                                <?php 
                                $val = strtolower(trim($feature['business']));
                                if ($val === 'yes') {
                                    echo '<span class="text-green-600 text-xl">✔</span>';
                                } elseif ($val === 'no') {
                                    echo '<span class="text-red-500 text-xl">✘</span>';
                                } else {
                                    echo htmlspecialchars($feature['business']);
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($comparison_features)): ?>
                        <tr>
                            <td colspan="5" class="border border-gray-300 px-4 py-8 text-center text-gray-500">
                                কোনো তথ্য পাওয়া যায়নি।
                            </td>
                        </tr>
                        <?php endif; ?>
                        
                    </tbody>
                </table>
            </div>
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

<!-- Order Modal -->
<div id="orderModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeOrderModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-4 border-blue-600">
            <div class="bg-blue-600 px-4 py-3 sm:px-6">
                <h3 class="text-xl leading-6 font-bold text-white" id="modal-title">অর্ডার কনফার্ম করুন</h3>
            </div>
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <form id="orderForm" onsubmit="submitOrder(event)" class="space-y-4">
                    <?php csrf_field(); ?>
                    <input type="hidden" id="pkg_name" name="package_name">
                    <input type="hidden" id="pkg_price" name="package_price">
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">আপনার নাম</label>
                        <input type="text" name="name" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-50" placeholder="আপনার নাম লিখুন">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">ফোন নম্বর</label>
                        <input type="text" name="phone" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-50" placeholder="01XXX-XXXXXX">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">ঠিকানা</label>
                        <textarea name="address" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-50" rows="3" placeholder="পূর্ণ ঠিকানা..."></textarea>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">লোকেশন</label>
                        <select name="location" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-50">
                            <option value="">সিলেক্ট করুন...</option>
                            <?php foreach ($coverage_areas as $area): ?>
                                <option value="<?php echo htmlspecialchars($area['name']); ?>"><?php echo htmlspecialchars($area['name']); ?></option>
                            <?php endforeach; ?>
                            <option value="Other">অন্যান্য</option>
                        </select>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse -mx-6 -mb-6 mt-4 border-t">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            কনফার্ম করুন
                        </button>
                        <button type="button" onclick="closeOrderModal()" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            বাতিল
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openOrderModal(pkgName, pkgPrice) {
    document.getElementById('pkg_name').value = pkgName;
    document.getElementById('pkg_price').value = pkgPrice;
    document.getElementById('modal-title').innerText = 'অর্ডার: ' + pkgName + ' (৳' + pkgPrice + ')';
    document.getElementById('orderModal').classList.remove('hidden');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.add('hidden');
}

function submitOrder(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.innerText;
    btn.innerText = 'সাবমিট হচ্ছে...';
    btn.disabled = true;

    const formData = new FormData(e.target);
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert(data.message); // Simple alert for now, can be improved
            closeOrderModal();
            e.target.reset();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong!');
    })
    .finally(() => {
        btn.innerText = originalText;
        btn.disabled = false;
    });
}
</script>

<?php include 'includes/footer.php'; ?>
