<?php
require_once 'config.php';
require_once 'includes/header.php';

// Fetch payment settings
$stmt = $pdo->query("SELECT * FROM payment_settings WHERE id=1");
$payment = $stmt->fetch();

// Fetch active payment methods
$stmt = $pdo->query("SELECT * FROM payment_methods WHERE is_active=1 ORDER BY display_order ASC");
$methods = $stmt->fetchAll();

// Fetch active instructions
$stmt = $pdo->query("SELECT * FROM payment_instructions WHERE is_active=1 ORDER BY step_number ASC");
$instructions = $stmt->fetchAll();

$bkash_enabled = !empty($bkash_settings['is_active']) && !empty($bkash_settings['app_key']);
$bkash_msg = $_GET['bkash'] ?? '';
$nagad_enabled = !empty($nagad_settings['is_active']) && !empty($nagad_settings['merchant_id']);
$nagad_msg = $_GET['nagad'] ?? '';
?>

<style>
    .payment-hero { background-size: cover; background-position: center; overflow: hidden; }
    .payment-method-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .payment-method-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>

    <!-- Hero Section – packages/contact এর মতো একই ডিজাইন -->
    <header class="payment-hero relative py-20 sm:py-24 text-center text-white min-h-[320px] flex flex-col items-center justify-center" style="background: linear-gradient(145deg, #0f172a 0%, #1e40af 25%, #2563eb 50%, #6366f1 75%, #7c3aed 100%);">
        <!-- ব্যাকগ্রাউন্ড ইমেজ – পেমেন্ট/টাকা থিম -->
        <div class="absolute inset-0 opacity-[0.12]" style="background-image: url('https://images.unsplash.com/photo-1553729459-efe14ef6055d?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;"></div>
        <!-- ডেকোরেটিভ ব্লব -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-400/15 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-indigo-300/10 blur-3xl"></div>
        </div>
        <div class="relative z-10 px-4">
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-sm">
                <?php echo htmlspecialchars($payment['hero_title'] ?? '💳 বিল পরিশোধ করুন'); ?>
            </h1>
            <p class="text-lg sm:text-xl text-white/90 max-w-2xl mx-auto">
                <?php echo htmlspecialchars($payment['hero_subtitle'] ?? 'বিকাশ ও নগদ দিয়ে সহজেই বিল পরিশোধ করুন।'); ?>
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

<!-- bKash callback message -->
<?php if ($bkash_msg === 'success'): ?>
<div class="container mx-auto px-4 pt-6">
    <div class="max-w-2xl mx-auto bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded">
        <strong>সফল!</strong> bKash পেমেন্ট সম্পন্ন হয়েছে। ট্রানজেকশন আইডি: <?php echo htmlspecialchars($_GET['trx'] ?? ''); ?>
    </div>
</div>
<?php elseif ($bkash_msg === 'failure'): ?>
<div class="container mx-auto px-4 pt-6">
    <div class="max-w-2xl mx-auto bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded">পেমেন্ট ব্যর্থ হয়েছে। আবার চেষ্টা করুন।</div>
</div>
<?php elseif ($bkash_msg === 'cancelled'): ?>
<div class="container mx-auto px-4 pt-6">
    <div class="max-w-2xl mx-auto bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded">পেমেন্ট বাতিল করা হয়েছে।</div>
</div>
<?php endif; ?>

<?php if ($nagad_msg === 'success'): ?>
<div class="container mx-auto px-4 pt-6">
    <div class="max-w-2xl mx-auto bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded">
        <strong>সফল!</strong> Nagad পেমেন্ট সম্পন্ন হয়েছে। রেফারেন্স: <?php echo htmlspecialchars($_GET['trx'] ?? ''); ?>
    </div>
</div>
<?php elseif ($nagad_msg === 'failure'): ?>
<div class="container mx-auto px-4 pt-6">
    <div class="max-w-2xl mx-auto bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded">Nagad পেমেন্ট ব্যর্থ। আবার চেষ্টা করুন।</div>
</div>
<?php endif; ?>

<!-- Payment Methods -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12 text-blue-900">
                পেমেন্ট মাধ্যম নির্বাচন করুন
            </h2>

            <div class="grid md:grid-cols-3 gap-6 mb-12">
                <?php foreach ($methods as $method): 
                    $colorMap = [
                        'pink' => ['bg' => 'bg-pink-100', 'text' => 'text-pink-600', 'btn' => 'bg-pink-600 hover:bg-pink-700'],
                        'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'btn' => 'bg-orange-600 hover:bg-orange-700'],
                        'purple' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'btn' => 'bg-purple-600 hover:bg-purple-700'],
                        'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'btn' => 'bg-green-600 hover:bg-green-700'],
                        'blue' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'btn' => 'bg-blue-600 hover:bg-blue-700']
                    ];
                    $colors = $colorMap[$method['color']] ?? $colorMap['blue'];
                    $is_bkash = (stripos($method['name'], 'bkash') !== false);
                    $is_nagad = (stripos($method['name'], 'nagad') !== false);
                    $show_bkash_gateway = $is_bkash;
                    $show_nagad_gateway = $is_nagad;
                ?>
                <div class="payment-method-card bg-white rounded-2xl p-8 text-center shadow-lg border-2 border-transparent">
                <div class="w-20 h-20 mx-auto mb-4 flex items-center justify-center <?php echo $colors['bg']; ?> rounded-full overflow-hidden">
                    <?php if (!empty($method['icon_image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($method['icon_image_path']); ?>" alt="<?php echo htmlspecialchars($method['name']); ?>" class="w-12 h-12 object-contain">
                    <?php else: ?>
                        <span class="text-4xl"><?php echo $method['icon']; ?></span>
                    <?php endif; ?>
                </div>
                    <h3 class="text-xl font-bold mb-2 <?php echo $colors['text']; ?>">
                        <?php echo htmlspecialchars($method['name']); ?>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">
                        <?php echo htmlspecialchars($method['description']); ?>
                    </p>
                    <?php if ($show_bkash_gateway): ?>
                    <div class="space-y-3">
                        <input type="number" id="bkash_amount" min="1" step="1" placeholder="অ্যামাউন্ট (৳)" class="w-full rounded-lg border border-gray-300 text-gray-900 font-bold py-2.5 px-3 text-center">
                        <button type="button" id="bkash_pay_btn" class="w-full inline-block <?php echo $colors['btn']; ?> text-white font-bold py-3 px-8 rounded-xl transition transform hover:-translate-y-1 shadow-md">
                            bKash এ পেমেন্ট করুন
                        </button>
                        <p id="bkash_error" class="text-sm text-red-600 hidden"></p>
                    </div>
                    <?php elseif ($show_nagad_gateway): ?>
                    <div class="space-y-3">
                        <input type="number" id="nagad_amount" min="1" step="1" placeholder="অ্যামাউন্ট (৳)" class="w-full rounded-lg border border-gray-300 text-gray-900 font-bold py-2.5 px-3 text-center">
                        <button type="button" id="nagad_pay_btn" class="w-full inline-block <?php echo $colors['btn']; ?> text-white font-bold py-3 px-8 rounded-xl transition transform hover:-translate-y-1 shadow-md">
                            Nagad এ পেমেন্ট করুন
                        </button>
                        <p id="nagad_error" class="text-sm text-red-600 hidden"></p>
                    </div>
                    <?php else: ?>
                    <a href="<?php echo htmlspecialchars($method['payment_url']); ?>" target="_blank" 
                       class="inline-block <?php echo $colors['btn']; ?> text-white font-bold py-3 px-8 rounded-xl transition transform hover:-translate-y-1 shadow-md">
                        <?php echo $is_bkash ? 'bKash এ পেমেন্ট করুন' : ($is_nagad ? 'Nagad এ পেমেন্ট করুন' : 'পেমেন্ট করুন'); ?>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php
            $has_bkash_card = false;
            $has_nagad_card = false;
            foreach ($methods as $m) {
                if (stripos($m['name'], 'bkash') !== false) $has_bkash_card = true;
                if (stripos($m['name'], 'nagad') !== false) $has_nagad_card = true;
            }
            if ($has_bkash_card):
            ?>
            <script>
            (function(){
                var btn = document.getElementById('bkash_pay_btn');
                var amountInput = document.getElementById('bkash_amount');
                var errEl = document.getElementById('bkash_error');
                if (!btn || !amountInput) return;
                btn.addEventListener('click', function(){
                    var amount = (amountInput.value || '').trim();
                    if (!amount || parseFloat(amount) < 1) {
                        errEl.textContent = 'সঠিক অ্যামাউন্ট দিন।';
                        errEl.classList.remove('hidden');
                        return;
                    }
                    errEl.classList.add('hidden');
                    btn.disabled = true;
                    btn.textContent = 'লোড হচ্ছে...';
                    var form = new FormData();
                    form.append('amount', amount);
                    fetch('api/bkash_create_payment.php', { method: 'POST', body: form })
                        .then(function(r){ return r.json(); })
                        .then(function(d){
                            if (d.success && d.bkashURL) {
                                window.location.href = d.bkashURL;
                            } else {
                                errEl.textContent = d.error || 'পেমেন্ট সৃষ্টি করতে সমস্যা।';
                                errEl.classList.remove('hidden');
                                btn.disabled = false;
                                btn.textContent = 'bKash এ পেমেন্ট করুন';
                            }
                        })
                        .catch(function(){
                            errEl.textContent = 'নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।';
                            errEl.classList.remove('hidden');
                            btn.disabled = false;
                            btn.textContent = 'bKash এ পেমেন্ট করুন';
                        });
                });
            })();
            </script>
            <?php endif;
            if ($has_nagad_card):
            ?>
            <script>
            (function(){
                var btn = document.getElementById('nagad_pay_btn');
                var amountInput = document.getElementById('nagad_amount');
                var errEl = document.getElementById('nagad_error');
                if (!btn || !amountInput) return;
                btn.addEventListener('click', function(){
                    var amount = (amountInput.value || '').trim();
                    if (!amount || parseFloat(amount) < 1) {
                        errEl.textContent = 'সঠিক অ্যামাউন্ট দিন।';
                        errEl.classList.remove('hidden');
                        return;
                    }
                    errEl.classList.add('hidden');
                    btn.disabled = true;
                    btn.textContent = 'লোড হচ্ছে...';
                    var form = new FormData();
                    form.append('amount', amount);
                    fetch('api/nagad_create_payment.php', { method: 'POST', body: form })
                        .then(function(r){ return r.json(); })
                        .then(function(d){
                            if (d.success && d.callBackUrl) {
                                window.location.href = d.callBackUrl;
                            } else {
                                errEl.textContent = d.error || 'পেমেন্ট সৃষ্টি করতে সমস্যা।';
                                errEl.classList.remove('hidden');
                                btn.disabled = false;
                                btn.textContent = 'Nagad এ পেমেন্ট করুন';
                            }
                        })
                        .catch(function(){
                            errEl.textContent = 'নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।';
                            errEl.classList.remove('hidden');
                            btn.disabled = false;
                            btn.textContent = 'Nagad এ পেমেন্ট করুন';
                        });
                });
            })();
            </script>
            <?php endif; ?>

            <!-- Online Banking Card -->
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-8 md:p-12 text-white text-center shadow-2xl">
                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center bg-white bg-opacity-20 rounded-full">
                    <span class="text-3xl">🏦</span>
                </div>
                <h3 class="text-2xl font-bold mb-3">
                    <?php echo htmlspecialchars($payment['online_banking_title'] ?? 'অনলাইন ব্যাংকিং'); ?>
                </h3>
                <p class="mb-6 text-blue-100">
                    <?php echo htmlspecialchars($payment['online_banking_description'] ?? ''); ?>
                </p>
                <a href="<?php echo htmlspecialchars($payment['online_banking_url'] ?? '#'); ?>" target="_blank" 
                   class="inline-block bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-black py-4 px-10 rounded-xl text-lg shadow-lg transition transform hover:-translate-y-1">
                    অনলাইন পেমেন্ট করুন
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Payment Instructions -->
<?php if (count($instructions) > 0): ?>
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12 text-blue-900">
                <?php echo htmlspecialchars($payment['instructions_title'] ?? 'কিভাবে পেমেন্ট করবেন?'); ?>
            </h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <?php foreach ($instructions as $instruction): ?>
                <div class="flex gap-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xl">
                            <?php echo $instruction['step_number']; ?>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold mb-2 text-blue-900">
                            <?php echo htmlspecialchars($instruction['title']); ?>
                        </h3>
                        <p class="text-gray-600">
                            <?php echo htmlspecialchars($instruction['description']); ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Support Section -->
<section class="py-12 bg-blue-50">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h3 class="text-2xl font-bold mb-4 text-blue-900">
                <?php echo htmlspecialchars($payment['support_title'] ?? 'পেমেন্ট নিয়ে সমস্যা?'); ?>
            </h3>
            <p class="text-gray-700 mb-6">
                <?php echo htmlspecialchars($payment['support_description'] ?? ''); ?>
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:<?php echo htmlspecialchars($payment['support_phone'] ?? ''); ?>" 
                   class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-md">
                    <span class="text-xl">📞</span>
                    <span>কল করুন</span>
                </a>
                <a href="/contact.php" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-100 text-blue-900 font-bold py-3 px-8 rounded-xl transition shadow-md border-2 border-blue-200">
                    <span class="text-xl">💬</span>
                    <span>মেসেজ পাঠান</span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
