<?php
require_once 'config.php';

// সাইট বন্ধ থাকলে শুধু হোমপেজে অফলাইন পেজ দেখান
$site_online = (int)($settings['site_online'] ?? 1);
if ($site_online === 0) {
    $siteName = htmlspecialchars($settings['site_name'] ?? 'বায়েজিদ অনলাইন');
    header('Content-Type: text/html; charset=utf-8');
    ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $siteName; ?> - সাইট বন্ধ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Hind Siliguri', sans-serif; } </style>
</head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-md">
        <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-slate-700 flex items-center justify-center">
            <svg class="w-10 h-10 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h1 class="text-2xl font-bold text-yellow-400 mb-2"><?php echo $siteName; ?></h1>
        <p class="text-slate-300 mb-6">সাইটটি সাময়িকভাবে বন্ধ আছে। শীঘ্রই আবার চালু হবে।</p>
        <a href="admin/index.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition">অ্যাডমিন লগইন</a>
    </div>
</body>
</html>
<?php
    exit;
}

// Track visitor for analytics (unique per IP per day)
try {
    $visitor_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $today = date('Y-m-d');
    
    // Check if this IP already visited today
    $stmt = $pdo->prepare("SELECT id FROM visitor_stats WHERE ip_address = ? AND visit_date = ?");
    $stmt->execute([$visitor_ip, $today]);
    
    if (!$stmt->fetch()) {
        // New visitor for today, record it
        $stmt = $pdo->prepare("INSERT INTO visitor_stats (visit_date, ip_address, page_viewed) VALUES (?, ?, 'homepage')");
        $stmt->execute([$today, $visitor_ip]);
    }
} catch (PDOException $e) {
    // Silently fail if visitor_stats table doesn't exist yet
}

// Fetch packages
// Fetch packages (Limit 3 for Home Page, sort by Order)
$stmt = $pdo->query("SELECT * FROM packages ORDER BY display_order ASC");
$packages = $stmt->fetchAll();

// Fetch coverage areas
$stmt = $pdo->query("SELECT * FROM coverage_areas");
$coverage_areas = $stmt->fetchAll();

// Client logos (admin uploads to uploads/client_logos)
$client_logos_dir = __DIR__ . '/uploads/client_logos';
$client_logos = [];
if (is_dir($client_logos_dir)) {
    foreach (['jpg', 'jpeg', 'png', 'gif', 'webp'] as $ext) {
        foreach (glob($client_logos_dir . '/*.' . $ext) ?: [] as $path) {
            $client_logos[] = 'uploads/client_logos/' . basename($path);
        }
    }
}

// Fetch features (Why Use Our Service)
try {
    $stmt = $pdo->query("SELECT * FROM features WHERE is_active=1 ORDER BY display_order ASC");
    $features = $stmt->fetchAll();
} catch (PDOException $e) {
    $features = [];
}

// Fetch services
try {
    $stmt = $pdo->query("SELECT * FROM services WHERE is_active=1 ORDER BY display_order ASC");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    $services = [];
}

include 'includes/header.php';
?>

<?php
// Fetch Hero Slides
try {
    $stmt = $pdo->query("SELECT * FROM hero_slides WHERE is_active=1 ORDER BY display_order ASC");
    $hero_slides = $stmt->fetchAll();
} catch (PDOException $e) {
    $hero_slides = [];
}

// Fallback if no slides
if (empty($hero_slides)) {
    $hero_slides[] = [
        'title' => 'গতির দুনিয়ায় আপনাকে স্বাগতম!',
        'description' => 'বাইজিদ অনলাইন দিচ্ছে বাফারলেস ইন্টারনেট এবং নিরবিচ্ছিন্ন সেবা।',
        'image_path' => 'img/f2.jpg',
        'button_text' => 'প্যাকেজ দেখুন',
        'button_link' => '#packages'
    ];
}
?>
    <style>
        /* হিরো – প্রফেশনাল বাংলা টাইপোগ্রাফি (সাইটের ফন্টই) */
        .hero-section { background-size: cover; background-position: center; overflow: hidden; }
        .hero-overlay { background: linear-gradient(135deg, rgba(15, 23, 42, 0.52) 0%, rgba(30, 58, 138, 0.45) 50%, rgba(15, 23, 42, 0.58) 100%); }
        .hero-badge {
            background: rgba(255,255,255,0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2);
            font-weight: 600; letter-spacing: 0.06em; word-spacing: 0.05em;
            text-rendering: optimizeLegibility; -webkit-font-smoothing: antialiased;
        }
        .hero-title {
            text-shadow: 0 2px 28px rgba(0,0,0,0.4);
            letter-spacing: 0.03em; word-spacing: 0.02em; line-height: 1.2;
            font-weight: 800; text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased; font-optical-sizing: auto;
        }
        .hero-desc {
            text-shadow: 0 1px 14px rgba(0,0,0,0.3);
            letter-spacing: 0.025em; word-spacing: 0.03em; line-height: 1.7;
            font-weight: 300; text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        /* স্ট্যাগারড এন্ট্রি – মাথা নস্টো */
        .hero-anim-item { opacity: 0; transform: translateY(32px) scale(0.97); animation: heroReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .hero-anim-1 { animation-delay: 0.1s; }
        .hero-anim-2 { animation-delay: 0.25s; }
        .hero-anim-3 { animation-delay: 0.45s; }
        .hero-anim-4 { animation-delay: 0.65s; }
        @keyframes heroReveal {
            from { opacity: 0; transform: translateY(32px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* প্রফেশনাল বাটন – অ্যানিমেটেড */
        .btn-pro { font-weight: 600; letter-spacing: 0.02em; min-height: 48px; border-radius: 12px; transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1); outline: none; }
        .btn-pro:focus-visible { box-shadow: 0 0 0 3px rgba(255,255,255,0.4); }
        .btn-pro:active { transform: translateY(-1px) scale(0.99); }
        /* প্রাইমারি বাটন – নরম গ্লো পালস */
        .hero-btn-primary {
            box-shadow: 0 4px 14px rgba(0,0,0,0.15), 0 2px 6px rgba(234, 179, 8, 0.25);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, background-color 0.25s ease;
            animation: btnGlowPulse 2.5s ease-in-out infinite;
        }
        .hero-btn-primary:hover { animation: none; transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,0.2), 0 4px 14px rgba(234, 179, 8, 0.5); }
        .hero-btn-primary:hover .btn-arrow { animation: btnArrowBounce 0.6s ease; }
        .hero-btn-primary:focus-visible { box-shadow: 0 0 0 3px rgba(255,255,255,0.4); }
        @keyframes btnGlowPulse {
            0%, 100% { box-shadow: 0 4px 14px rgba(0,0,0,0.15), 0 2px 6px rgba(234, 179, 8, 0.25); }
            50% { box-shadow: 0 6px 20px rgba(0,0,0,0.18), 0 4px 12px rgba(234, 179, 8, 0.4); }
        }
        @keyframes btnArrowBounce { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(4px); } }
        .hero-btn-secondary {
            border: 2px solid rgba(255,255,255,0.9);
            transition: background 0.3s ease, transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s, box-shadow 0.3s ease;
        }
        .hero-btn-secondary:hover { background: rgba(255,255,255,0.2); transform: translateY(-3px); border-color: #fff; box-shadow: 0 8px 24px rgba(0,0,0,0.15); }
        .hero-btn-secondary:hover .btn-arrow { animation: btnArrowBounce 0.6s ease; }
        .hero-btn-secondary:focus-visible { box-shadow: 0 0 0 3px rgba(255,255,255,0.35); }
        /* স্পিড বাটন – পালস + হোভারে শাইন */
        .speed-test-btn {
            font-weight: 700; letter-spacing: 0.02em; min-height: 52px; border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative; overflow: hidden;
            animation: btnSpeedPulse 2.5s ease-in-out infinite;
        }
        .speed-test-btn::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transition: left 0.6s ease;
        }
        .speed-test-btn:hover { animation: none; transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,0.25); }
        .speed-test-btn:hover::before { left: 100%; }
        .speed-test-btn:focus-visible { outline: 2px solid rgba(255,255,255,0.8); outline-offset: 2px; }
        @keyframes btnSpeedPulse {
            0%, 100% { box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
            50% { box-shadow: 0 6px 24px rgba(0,0,0,0.18); }
        }

        /* স্ক্রল ইন্ডিকেটর – ফ্লোট + ফেড */
        .hero-scroll { animation: heroScrollFloat 2.5s ease-in-out infinite; }
        @keyframes heroScrollFloat {
            0%, 100% { transform: translateY(0) translateX(-50%); opacity: 0.85; }
            50% { transform: translateY(10px) translateX(-50%); opacity: 1; }
        }
        .hero-scroll svg { animation: heroScrollArrow 2.5s ease-in-out infinite; }
        @keyframes heroScrollArrow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(4px); }
        }

        /* স্লাইড চেঞ্জে টেক্সট ট্রানজিশন */
        .hero-text-transition { transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1), transform 0.5s cubic-bezier(0.22, 1, 0.36, 1); }
    </style>
    <header id="hero-section" class="hero-section min-h-[420px] sm:min-h-[520px] lg:min-h-[600px] flex items-end lg:items-center justify-center text-center text-white relative transition-all duration-1000 ease-in-out pb-16 lg:pb-0" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.52) 0%, rgba(30, 58, 138, 0.45) 50%, rgba(15, 23, 42, 0.58) 100%), url('<?php echo htmlspecialchars($hero_slides[0]['image_path']); ?>');">
        <div class="hero-overlay absolute inset-0 z-[1] pointer-events-none"></div>
        <div id="particles-js" class="absolute inset-0 z-[2] pointer-events-none" style="opacity: 0.65;"></div>
        <div class="px-4 sm:px-6 max-w-4xl mx-auto z-10 relative">
            <span class="hero-badge hero-anim-item hero-anim-1 inline-block text-xs sm:text-sm font-semibold tracking-wide text-white/95 px-4 py-2 rounded-full mb-6"><?php echo htmlspecialchars($settings['site_tagline'] ?? 'চট্টগ্রামের নম্বর ১ হাইস্পীড ইন্টারনেট'); ?></span>
            <h2 id="hero-title" class="hero-title hero-anim-item hero-anim-2 hero-text-transition text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold mb-5 leading-tight"><?php echo htmlspecialchars($hero_slides[0]['title']); ?></h2>
            <p id="hero-desc" class="hero-desc hero-anim-item hero-anim-3 hero-text-transition text-lg sm:text-xl md:text-2xl text-white/95 font-light max-w-2xl mx-auto mb-10 leading-relaxed"><?php echo htmlspecialchars($hero_slides[0]['description']); ?></p>
            <div class="hero-anim-item hero-anim-4 flex flex-col sm:flex-row justify-center gap-4 mb-12 sm:mb-16 lg:mb-20">
                <a id="hero-btn" href="<?php echo htmlspecialchars($hero_slides[0]['button_link']); ?>" class="btn-pro hero-btn-primary inline-flex items-center justify-center gap-2.5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold py-3.5 px-8 rounded-xl text-base sm:text-lg"><?php echo htmlspecialchars($hero_slides[0]['button_text']); ?> <svg class="btn-arrow w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                <a href="tel:<?php echo htmlspecialchars($settings['phone']); ?>" class="btn-pro hero-btn-secondary inline-flex items-center justify-center gap-2.5 font-bold py-3.5 px-8 rounded-xl text-base sm:text-lg text-white bg-transparent">কল করুন <svg class="btn-arrow w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></a>
            </div>
        </div>
        <a href="#packages" class="absolute bottom-12 sm:bottom-14 left-1/2 -translate-x-1/2 z-10 hero-scroll text-white/80 hover:text-white flex flex-col items-center gap-1 text-sm font-medium">
            <span>স্ক্রল করুন</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </a>
        <div class="absolute bottom-0 left-0 right-0 z-10 pointer-events-none">
            <svg class="w-full h-12 sm:h-16" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 80V50Q360 10 720 50T1440 50V80H0Z" fill="<?php echo htmlspecialchars($settings['speed_bg_color'] ?? '#6d28d9'); ?>"/>
            </svg>
        </div>
    </header>

    <!-- Particles.js – Hero: ভাসমান স্টারডাস্ট স্টাইল (লাইন ছাড়া, উপরের দিকে ভাসা) -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <style> #particles-js canvas { display: block; vertical-align: bottom; } </style>
    <script>
        (function() {
            var el = document.getElementById("particles-js");
            if (!el) return;
            window.particlesJS("particles-js", {
                particles: {
                    number: { value: 120, density: { enable: true, value_area: 600 } },
                    color: { value: ["#ffffff", "#fef3c7", "#fde68a"] },
                    shape: { type: "circle" },
                    opacity: { value: 0.5, random: { enable: true, minimumValue: 0.15 } },
                    size: { value: 2, random: { enable: true, minimumValue: 0.8 } },
                    line_linked: { enable: false },
                    move: { enable: true, speed: 1.2, direction: "top", random: true, straight: false, out_mode: "out", bounce: false }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: { onhover: { enable: true, mode: "bubble" }, onclick: { enable: true, mode: "repulse" }, resize: true },
                    modes: { bubble: { distance: 200, size: 4, opacity: 0.4, speed: 2, color: "#fef3c7" }, repulse: { distance: 100, duration: 0.5 } }
                },
                retina_detect: true
            });
        })();
    </script>

    <?php if (count($hero_slides) > 1): ?>
    <script>
        const heroSlides = <?php echo json_encode($hero_slides); ?>;
        let currentSlide = 0;
        const heroSection = document.getElementById('hero-section');
        const heroTitle = document.getElementById('hero-title');
        const heroDesc = document.getElementById('hero-desc');
        const heroBtn = document.getElementById('hero-btn');

        setInterval(() => {
            currentSlide = (currentSlide + 1) % heroSlides.length;
            const slide = heroSlides[currentSlide];

            // স্মুথ আউট – নিচে সরে গিয়ে ফেড আউট
            heroTitle.style.opacity = 0;
            heroTitle.style.transform = 'translateY(-16px) scale(0.98)';
            heroDesc.style.opacity = 0;
            heroDesc.style.transform = 'translateY(-12px) scale(0.98)';

            setTimeout(() => {
                heroSection.style.backgroundImage = `linear-gradient(135deg, rgba(15, 23, 42, 0.52) 0%, rgba(30, 58, 138, 0.45) 50%, rgba(15, 23, 42, 0.58) 100%), url('${slide.image_path}')`;
                heroTitle.textContent = slide.title;
                heroDesc.textContent = slide.description;
                heroBtn.textContent = slide.button_text;
                heroBtn.href = slide.button_link;

                // নতুন কন্টেন্ট নিচ থেকে স্মুথ ইন
                heroTitle.style.transform = 'translateY(20px) scale(0.98)';
                heroDesc.style.transform = 'translateY(16px) scale(0.98)';
                requestAnimationFrame(() => {
                    heroTitle.style.opacity = 1;
                    heroTitle.style.transform = 'translateY(0) scale(1)';
                    heroDesc.style.opacity = 1;
                    heroDesc.style.transform = 'translateY(0) scale(1)';
                });
            }, 450);
        }, 5000);
    </script>
    <?php endif; ?>

    <?php $speedBg = htmlspecialchars($settings['speed_bg_color'] ?? '#6d28d9'); ?>
    <section class="speed-check-section relative py-16 sm:py-20 overflow-hidden" style="background: linear-gradient(135deg, <?php echo $speedBg; ?> 0%, <?php echo $speedBg; ?> 45%, rgba(88, 28, 135, 0.98) 100%);">
        <!-- পিছনে ডেকোরেটিভ ব্লব -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-20">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-blue-300 blur-3xl"></div>
        </div>
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-8 relative z-10">
            <div class="mb-0 text-center md:text-left">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-2 text-white drop-shadow-sm"><?php echo htmlspecialchars($settings['speed_title'] ?? 'আপনার ইন্টারনেট স্পিড চেক করুন'); ?></h2>
                <p class="text-blue-100/95 text-base sm:text-lg italic max-w-xl"><?php echo htmlspecialchars($settings['speed_subtitle'] ?? 'সরাসরি সার্ভারের সাথে আপনার বর্তমান গতি পরীক্ষা করে দেখুন।'); ?></p>
            </div>
            <a href="<?php echo htmlspecialchars($settings['speed_btn_url'] ?? 'https://fast.com'); ?>" target="_blank" rel="noopener" class="btn-pro speed-test-btn inline-flex items-center justify-center gap-2.5 w-full sm:w-auto bg-white text-blue-900 py-4 px-8 sm:px-10 text-base sm:text-lg rounded-xl shadow-lg hover:bg-amber-400 hover:text-slate-900 border-2 border-white/40">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                স্পিড টেস্ট শুরু করুন
            </a>
        </div>
        <!-- নিচের কার্ভ – প্যাকেজ সেকশনে ট্রানজিশন -->
        <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none" style="margin-bottom: -1px;">
            <svg class="w-full h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 100V60Q360 0 720 60T1440 60V100H0Z" fill="white"/>
                <path d="M0 100V75Q360 35 720 75T1440 75V100H0Z" fill="white" opacity="0.9"/>
            </svg>
        </div>
    </section>

    <?php
    // Separate packages by category
    $home_packages = array_filter($packages, function($p) { return $p['category'] !== 'corporate'; });
    $corporate_packages = array_filter($packages, function($p) { return $p['category'] === 'corporate'; });
    ?>

    <!-- Home Packages Section – সাদা ব্যাকগ্রাউন্ডে টেক্সচার -->
    <section id="packages" class="packages-section relative py-20 sm:py-24 overflow-hidden">
        <!-- বেস + টেক্সচার লেয়ার -->
        <div class="absolute inset-0 bg-gradient-to-b from-slate-50/90 via-white to-white"></div>
        <!-- গ্রিড টেক্সচার -->
        <div class="absolute inset-0 opacity-[0.06]" style="background-image: linear-gradient(#cbd5e1 1px, transparent 1px), linear-gradient(90deg, #cbd5e1 1px, transparent 1px); background-size: 28px 28px;"></div>
        <!-- ডট টেক্সচার -->
        <div class="absolute inset-0 opacity-[0.05]" style="background-image: radial-gradient(circle at center, #94a3b8 1px, transparent 1px); background-size: 20px 20px;"></div>
        <!-- সাবটল ডায়াগোনাল স্ট্রাইপ -->
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: repeating-linear-gradient(-45deg, transparent, transparent 40px, #e2e8f0 40px, #e2e8f0 41px);"></div>
        <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-blue-200/60 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>
        <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-blue-50/50 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-indigo-50/40 blur-3xl pointer-events-none"></div>

        <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl sm:text-5xl font-bold mb-4" style="color: <?php echo htmlspecialchars($settings['packages_section_color'] ?? '#1f2937'); ?>;">হোম প্যাকেজসমূহ</h2>
            <div class="h-1.5 w-24 bg-blue-600 mx-auto rounded-full shadow-sm"></div>
            <p class="mt-4 text-gray-600 text-lg max-w-xl mx-auto">আপনার ব্যক্তিগত ব্যবহারের জন্য সেরা ইন্টারনেট প্যাকেজ</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 lg:gap-10">
            <?php foreach ($home_packages as $pkg): ?>
                <?php if ($pkg['is_popular']): ?>
                    <div class="bg-blue-900 rounded-3xl shadow-2xl p-8 transform scale-105 text-white text-center relative border-4 border-yellow-500">
                        <span class="absolute -top-4 left-1/2 -translate-x-1/2 bg-yellow-500 text-blue-900 px-6 py-1 rounded-full font-bold text-sm uppercase">জনপ্রিয়</span>
                        <h3 class="text-2xl font-bold"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                        <div class="my-6">
                            <span class="text-6xl font-black text-yellow-400"><?php echo htmlspecialchars(str_replace(' Mbps', '', $pkg['speed'])); ?></span> <span class="text-xl text-white">Mbps</span>
                        </div>
                        <ul class="text-blue-100 space-y-3 mb-8 text-md border-t border-blue-800 py-6">
                            <?php 
                            $pkg_features = explode(',', $pkg['features']);
                            foreach ($pkg_features as $feature): 
                            ?>
                                <li>✔️ <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="text-3xl font-bold text-white mb-6">৳<?php echo number_format($pkg['price']); ?> / মাস</p>
                        <button onclick="openOrderModal('<?php echo htmlspecialchars($pkg['name']); ?>', '<?php echo $pkg['price']; ?>')" class="w-full bg-yellow-500 text-blue-900 py-3 rounded-xl font-bold hover:bg-white transition shadow-lg">অর্ডার করুন</button>
                    </div>
                <?php else: ?>
                    <div class="bg-white p-8 rounded-2xl shadow-lg border-t-8 border-blue-400 text-center hover:shadow-2xl transition">
                        <h3 class="text-2xl font-bold text-blue-800"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                        <div class="my-6">
                            <span class="text-6xl font-black text-gray-800"><?php echo htmlspecialchars(str_replace(' Mbps', '', $pkg['speed'])); ?></span> <span class="text-xl">Mbps</span>
                        </div>
                        <ul class="text-gray-500 space-y-3 mb-8 text-md border-t border-b py-6">
                            <?php 
                            $pkg_features = explode(',', $pkg['features']);
                            foreach ($pkg_features as $feature): 
                            ?>
                                <li>✔️ <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="text-3xl font-bold text-blue-600 mb-6">৳<?php echo number_format($pkg['price']); ?> / মাস</p>
                        <button onclick="openOrderModal('<?php echo htmlspecialchars($pkg['name']); ?>', '<?php echo $pkg['price']; ?>')" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-md">অর্ডার করুন</button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-14">
            <a href="packages.php" class="inline-flex items-center gap-2 bg-white text-blue-900 font-bold py-4 px-8 rounded-xl border-2 border-blue-600/30 hover:bg-blue-900 hover:text-white hover:border-blue-900 transition-all shadow-md hover:shadow-xl text-lg">
                সকল প্যাকেজ দেখুন
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        </div>
    </section>

    <?php if (!empty($corporate_packages)): ?>
    <!-- Corporate Packages Section -->
    <section class="py-24 px-4 bg-gray-900 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-purple-900 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-900 rounded-full opacity-20 blur-3xl"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                 <span class="bg-purple-600 text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-widest mb-4 inline-block shadow-lg">Premium Business Plans</span>
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4 text-white tracking-tight">কর্পোরেট প্যাকেজসমূহ</h2>
                <div class="h-1.5 w-24 bg-gradient-to-r from-purple-500 to-blue-500 mx-auto rounded-full"></div>
                <p class="mt-6 text-gray-300 text-lg max-w-2xl mx-auto">আপনার ব্যবসার জন্য নিরবচ্ছিন্ন এবং উচ্চগতির ডেডিকেটেড ইন্টারনেট সংযোগ।</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($corporate_packages as $pkg): ?>
                    <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 hover:border-purple-500 transition duration-300 group relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition">
                            <svg class="w-24 h-24 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                        </div>
                        
                        <div class="p-8 text-center border-b border-gray-700">
                            <h3 class="text-2xl font-bold text-white mb-2"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                            <div class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400 my-4">
                                <?php echo htmlspecialchars(str_replace(' Mbps', '', $pkg['speed'])); ?><span class="text-xl text-gray-500 font-normal">Mbps</span>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <ul class="text-gray-300 space-y-4 mb-8 text-left">
                                <?php 
                                $pkg_features = explode(',', $pkg['features']);
                                foreach ($pkg_features as $feature): 
                                ?>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-purple-500 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <?php echo htmlspecialchars(trim($feature)); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <div class="text-center">
                                <p class="text-3xl font-bold text-white mb-6">৳<?php echo number_format($pkg['price']); ?> <span class="text-sm font-normal text-gray-500">/ মাস</span></p>
                                <button onclick="openOrderModal('<?php echo htmlspecialchars($pkg['name']); ?>', '<?php echo $pkg['price']; ?>')" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transform hover:-translate-y-1 transition duration-200">
                                    কর্পোরেট সংযোগ নিন
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-16">
                 <p class="text-gray-400 mb-6">আরও কাস্টম সলিউশন প্রয়োজন?</p>
                <a href="contact.php" class="inline-flex items-center text-purple-400 font-bold hover:text-purple-300 transition">
                    আমাদের সাথে কথা বলুন <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <section class="pt-5 pb-20 bg-white px-4">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-12">
                <div class="flex justify-center mb-4">
                     <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_w51pcehl.json" background="transparent" speed="1" style="width: 350px; height: 350px;" loop autoplay></lottie-player>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: <?php echo htmlspecialchars($settings['calc_section_color'] ?? '#1f2937'); ?>;"><?php echo htmlspecialchars($settings['calc_section_title'] ?? 'আপনার কতটুকু স্পিড প্রয়োজন?'); ?></h2>
                <p class="text-gray-600"><?php echo htmlspecialchars($settings['calc_section_subtitle'] ?? 'আমাদের স্পিড ক্যালকুলেটর ব্যবহার করে জানুন।'); ?></p>
            </div>
            <div id="calc-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6"></div>
            <div class="mt-10 flex flex-col md:flex-row justify-center items-center gap-4">
                <button onclick="calculateSpeed()" class="bg-[#6d28d9] text-white px-12 py-3 rounded-xl font-bold hover:bg-purple-700 transition w-full md:w-auto"><?php echo htmlspecialchars($settings['calc_btn_text'] ?? 'ক্যালকুলেট করুন'); ?></button>
            </div>
            <div id="result-box" class="hidden mt-8 p-6 bg-purple-50 border border-purple-200 rounded-xl text-center max-w-md mx-auto">
                <p id="result-text" class="text-purple-800 font-bold text-lg"></p>
            </div>
        </div>
    </section>

    <!-- Why Use Our Service Section -->
    <?php if (!empty($features)): ?>
    <section id="services" class="py-20 bg-white px-4">
        <div class="container mx-auto max-w-6xl text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-16 uppercase" style="color: <?php echo htmlspecialchars($settings['features_section_color'] ?? '#1f2937'); ?>;">কেন আমাদের সার্ভিস ব্যবহার করবেন ?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($features as $feature): ?>
                <div class="bg-[#f3f4f6] p-6 rounded-2xl flex items-center gap-4 text-left group hover:shadow-md transition">
                    <div class="text-4xl"><?php echo $feature['icon']; ?></div>
                    <div>
                        <h4 class="text-[#7c3aed] font-bold text-lg"><?php echo htmlspecialchars($feature['title']); ?></h4>
                        <?php if ($feature['description']): ?>
                            <a href="#" class="text-gray-400 text-sm hover:text-purple-600"><?php echo htmlspecialchars($feature['description']); ?> ></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Our Services Section -->
    <!-- Home Services Section -->
    <?php 
    if (!empty($services)) {
        $home_services = array_filter($services, function($s) { return ($s['category'] ?? 'home') !== 'corporate'; });
        $corporate_services = array_filter($services, function($s) { return ($s['category'] ?? 'home') === 'corporate'; });
    } else {
        $home_services = [];
        $corporate_services = [];
    }
    ?>

    <?php if (!empty($home_services)): ?>
    <section class="py-20 px-4 relative" style="background-color: #ffffff; background-image: linear-gradient(#e5e7eb 1px, transparent 1px), linear-gradient(90deg, #e5e7eb 1px, transparent 1px); background-size: 30px 30px;">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: <?php echo htmlspecialchars($settings['services_section_color'] ?? '#1f2937'); ?>;">আমাদের সার্ভিস সমূহ</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">আমরা শুধু ইন্টারনেট সেবাই নয়, বরং সম্পূর্ণ ডিজিটাল সল্যুশন প্রদান করি।</p>
                <div class="h-1.5 w-24 bg-blue-600 mx-auto rounded-full mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($home_services as $service): ?>
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all group border-t-4 border-blue-600">
                    <div class="text-5xl mb-4"><?php echo $service['icon']; ?></div>
                    <h3 class="text-2xl font-bold mb-3 group-hover:text-blue-600 transition"><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p class="text-gray-600 leading-relaxed"><?php echo htmlspecialchars($service['description']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Corporate Services Section -->
    <?php if (!empty($corporate_services)): ?>
    <section class="py-20 px-4 bg-gray-900 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-purple-600 rounded-full opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-600 rounded-full opacity-10 blur-3xl"></div>

        <div class="container mx-auto max-w-6xl relative z-10">
            <div class="text-center mb-16">
                <span class="bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest mb-4 inline-block">Enterprise Solutions</span>
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-white">কর্পোরেট সার্ভিস</h2>
                <p class="text-gray-300 max-w-2xl mx-auto text-lg italic">"ব্যবসার প্রবৃদ্ধির জন্য নির্ভরযোগ্য প্রযুক্তি পার্টনার"</p>
                <div class="h-1 bg-gradient-to-r from-purple-500 to-blue-500 w-24 mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($corporate_services as $service): ?>
                <div class="bg-gray-800 p-8 rounded-2xl shadow-2xl hover:bg-gray-750 transition-all border border-gray-700 hover:border-purple-500 group">
                    <div class="text-5xl mb-6 transform group-hover:scale-110 transition duration-300"><?php echo $service['icon']; ?></div>
                    <h3 class="text-2xl font-bold mb-3 text-purple-400 group-hover:text-purple-300 transition"><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p class="text-gray-400 leading-relaxed"><?php echo htmlspecialchars($service['description']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-12 text-center">
                <a href="contact.php" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-lg transition shadow-lg border border-purple-500">
                    কর্পোরেট সলিউশনের জন্য যোগাযোগ করুন
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- সন্তুষ্ট ক্লায়েন্ট সেকশন – কার্ভ ডিজাইন + মার্কি অ্যানিমেশন -->
    <style>
        @keyframes happyClientsMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        #happy-clients .marquee-track {
            animation: happyClientsMarquee 30s linear infinite;
        }
        #happy-clients .marquee-track:hover { animation-play-state: paused; }
        #happy-clients .client-logo-item {
            flex-shrink: 0;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        #happy-clients .client-logo-item:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
    <section id="happy-clients" class="py-20 px-4 relative overflow-x-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1e40af 100%);">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 24px 24px;"></div>
        <div class="container mx-auto max-w-6xl relative z-10 pb-4">
            <div class="text-center mb-8">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-white">আমাদের কর্পোরেট ক্লায়েন্ট</h2>
                <p class="text-blue-100/90 max-w-2xl mx-auto text-lg">আমাদের সেবায় সন্তুষ্ট হাজারো গ্রাহক। আপনারাও যুক্ত হোন।</p>
                <div class="h-1.5 w-24 bg-yellow-400 mx-auto rounded-full mt-4"></div>
            </div>
            <?php if (!empty($client_logos)): ?>
            <div class="marquee-wrap relative w-full overflow-hidden py-4">
                <div class="marquee-track flex items-center gap-8 md:gap-12" style="width: max-content;">
                    <?php
                    $logos_doubled = array_merge($client_logos, $client_logos);
                    foreach ($logos_doubled as $logo):
                    ?>
                    <div class="client-logo-item h-16 md:h-20 w-32 md:w-40 flex items-center justify-center rounded-xl bg-white/10 border border-white/15 p-3">
                        <img src="<?php echo htmlspecialchars($logo); ?>" alt="কর্পোরেট ক্লায়েন্ট লোগো" class="max-h-full max-w-full object-contain" loading="lazy">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <p class="text-center text-blue-100/80 py-6">শীঘ্রই আমাদের কর্পোরেট ক্লায়েন্টদের তথ্য এখানে যুক্ত করা হবে।</p>
            <?php endif; ?>
        </div>
        <!-- নিচের কার্ভ – সেকশনের নিচে সাদা সেকশনে ট্রানজিশন -->
        <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none z-10 leading-[0]">
            <svg class="w-full block h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 100V55Q360 5 720 55T1440 55V100H0Z" fill="white"/>
            </svg>
        </div>
    </section>

    <section id="coverage" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: <?php echo htmlspecialchars($settings['coverage_section_color'] ?? '#1f2937'); ?>;">আমাদের কভারেজ এরিয়া</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">আমরা চট্টগ্রামের বিভিন্ন গুরুত্বপূর্ণ এলাকায় অত্যন্ত দক্ষতার সাথে নিরবিচ্ছিন্ন ইন্টারনেট সেবা প্রদান করছি। নিচের এলাকাগুলোতে আমাদের সংযোগ উপলব্ধ আছে:</p>
                <div class="h-1.5 w-20 bg-blue-600 mx-auto rounded-full mt-4"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($coverage_areas as $area): ?>
                    <div class="bg-blue-50 p-6 rounded-xl border-l-4 border-blue-600 hover:bg-blue-600 hover:text-white transition-all group">
                        <h4 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($area['name']); ?></h4>
                        <p class="text-sm opacity-80 group-hover:text-blue-100"><?php echo htmlspecialchars($area['description']); ?></p>
                    </div>
                <?php endforeach; ?>

                <div class="bg-yellow-50 p-6 rounded-xl border-l-4 border-yellow-500">
                    <h4 class="text-xl font-bold mb-2 text-yellow-700">আপনার এলাকা নেই?</h4>
                    <p class="text-sm text-gray-600">আমাদের কল দিন আমরা দ্রুত আসছি!</p>
                </div>
            </div>
        </div>
    </section>

<!-- Order Modal -->
<div id="orderModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-2 px-2 sm:pt-4 sm:px-4 pb-16 sm:pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeOrderModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all w-full max-w-[calc(100vw-1rem)] sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-4 border-blue-600 max-h-[90vh] overflow-y-auto">
            <div class="bg-blue-600 px-4 py-3 sm:px-6">
                <h3 class="text-xl leading-6 font-bold text-white" id="modal-title">অর্ডার কনফার্ম করুন</h3>
            </div>
            <div class="bg-white px-3 pt-4 pb-4 sm:p-6 sm:pb-4">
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

<?php $live_chat_enabled = (int)($settings['live_chat_enabled'] ?? 1); if ($live_chat_enabled): ?>
<!-- Chat Widget -->
<div id="chat-widget" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 font-sans group">
    <!-- Greeting Bubble -->
    <div id="chat-greeting" class="absolute bottom-20 right-0 mb-2 w-64 bg-white p-4 rounded-xl shadow-xl border border-gray-100 transform transition-all duration-500 opacity-0 translate-y-4 origin-bottom-right">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0">
                👋
            </div>
            <div>
                <p class="text-sm text-gray-700 font-medium">Welcome to Baizid Online ! Ask your query here.</p>
            </div>
        </div>
        <!-- Close x -->
        <button onclick="closeGreeting()" class="absolute top-1 right-2 text-gray-400 hover:text-gray-600 text-xs font-bold">×</button>
    </div>

    <!-- Chat Button -->
    <button id="chat-toggle" onclick="toggleChat()" class="relative bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-2xl transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
        <!-- Online Badge on Button -->
        <span id="btn-status-badge" class="absolute top-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full hidden"></span>
        
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
    </button>

    <!-- Chat Window -->
    <div id="chat-window" class="hidden absolute bottom-16 right-0 w-[calc(100vw-2rem)] max-w-[22rem] sm:w-80 md:w-96 max-h-[85vh] h-[500px] bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col transition-all duration-300 transform origin-bottom-right scale-95 opacity-0">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-4 text-white shadow-md">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center border-2 border-white overflow-hidden">
                            <img src="uploads/logo/logo_1769651738.png" alt="Logo" class="w-full h-full object-contain p-1">
                        </div>
                        <span id="header-status-dot" class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-gray-400 border-2 border-blue-600 rounded-full"></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-base leading-tight">BOL Online Support 24/7</h3>
                        <p id="header-status-text" class="text-xs text-blue-100 mt-0.5 opacity-90">welcome to our Online support service</p>
                    </div>
                </div>
                <button onclick="toggleChat()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-full p-1 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Start Screen -->
        <div id="chat-start" class="p-6 bg-gray-50 flex-1 flex flex-col justify-center overflow-y-auto">
            <div class="text-center mb-6">
                <h4 class="text-gray-900 font-bold text-lg mb-1">Live Chat</h4>
                <p class="text-gray-500 text-xs">Fill out the form to start chatting.</p>
            </div>
            
            <form onsubmit="event.preventDefault(); startChat();" class="space-y-3">
                <input type="text" id="guest-name" required class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" placeholder="Enter your name">
                <input type="tel" id="guest-phone" required class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" placeholder="Mobile Number">
                <textarea id="guest-query" required class="w-full bg-white border border-gray-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none h-20" placeholder="Write your query here..."></textarea>
                
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition shadow-lg transform hover:-translate-y-0.5">Start Conversation</button>
            </form>
        </div>

        <!-- Chat Area -->
        <div id="chat-area" class="hidden flex-1 flex flex-col overflow-hidden">
            <div id="messages-container" class="flex-1 overflow-y-auto p-5 space-y-4 bg-gray-50 text-sm">
                <!-- Messages will appear here -->
                <div class="flex justify-center my-4">
                    <span class="text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">Conversation Started</span>
                </div>
            </div>
            <div class="p-4 bg-white border-t border-gray-100">
                <form onsubmit="event.preventDefault(); sendMessage();" class="flex items-center gap-3">
                    <input type="text" id="chat-input" class="flex-1 bg-gray-50 border border-gray-200 rounded-full px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all" placeholder="Type a message...">
                    <button type="submit" class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center hover:bg-blue-700 transition shadow-md transform hover:scale-105">
                        <svg class="w-5 h-5 transform rotate-90 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 text-center py-2 border-t border-gray-200">
            <p class="text-[10px] text-gray-500">Developed by - <a href="https://bengalbyte.com" target="_blank" class="text-blue-600 hover:text-blue-700 font-bold transition">Bengalbyte Team</a></p>
        </div>
    </div>
</div>

<script>
let chatSessionId = null;
let guestId = localStorage.getItem('chat_guest_id');
let lastMessageId = 0;
let chatPollInterval = null;
let statusPollInterval = null;

// On Load
document.addEventListener('DOMContentLoaded', () => {
    checkAgentStatus();
    statusPollInterval = setInterval(checkAgentStatus, 30000); // Check status every 30s
    
    // Show Greeting Bubble after 1 sec
    setTimeout(() => {
        if (document.getElementById('chat-window').classList.contains('hidden')) {
            const greeting = document.getElementById('chat-greeting');
            greeting.classList.remove('opacity-0', 'translate-y-4');
        }
    }, 1500);

    if (guestId) {
        // Check if session is actually active before resuming UI blindy
        // For now, simple resume
        resumeChat();
    }
});

function closeGreeting() {
    const greeting = document.getElementById('chat-greeting');
    greeting.classList.add('opacity-0', 'translate-y-4');
    setTimeout(() => greeting.remove(), 500);
}

function toggleChat() {
    const window = document.getElementById('chat-window');
    
    // Close greeting if chat opens
    if (window.classList.contains('hidden')) {
        closeGreeting();
        window.classList.remove('hidden');
        setTimeout(() => {
            window.classList.remove('scale-95', 'opacity-0');
            window.classList.add('scale-100', 'opacity-100');
        }, 10);
        
        if (chatSessionId) {
            scrollToBottom();
        }
    } else {
        window.classList.remove('scale-100', 'opacity-100');
        window.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            window.classList.add('hidden');
        }, 300);
    }
}

function checkAgentStatus() {
    fetch('api/chat_api.php?action=get_agent_status')
    .then(res => res.json())
    .then(data => {
        const dot = document.getElementById('header-status-dot');
        const badge = document.getElementById('btn-status-badge');
        
        if (data.status === 'online') {
            dot.classList.remove('bg-gray-400');
            dot.classList.add('bg-green-400');
            badge.classList.remove('hidden');
        } else {
            dot.classList.remove('bg-green-400');
            dot.classList.add('bg-gray-400');
            badge.classList.add('hidden');
        }
    });
}

function startChat() {
    const name = document.getElementById('guest-name').value.trim();
    const phone = document.getElementById('guest-phone').value.trim();
    const query = document.getElementById('guest-query').value.trim();

    if (!name || !phone || !query) return alert('Please fill in all fields');

    // Generate new guest ID
    if (!guestId) {
        guestId = 'guest_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('chat_guest_id', guestId);
    }

    initiateSession(name, phone, query);
}

function resumeChat() {
    initiateSession('Guest', '', '');
}

function initiateSession(name, phone, query) {
    fetch('api/chat_api.php?action=start_session', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ 
            name: name, 
            phone: phone, 
            initial_message: query,
            guest_id: guestId 
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.session_id) {
            chatSessionId = data.session_id;
            showChatArea();
            startPolling();
        }
    })
    .catch(err => console.log('Chat session check failed', err));
}

function showChatArea() {
    document.getElementById('chat-start').classList.add('hidden');
    document.getElementById('chat-area').classList.remove('hidden');
}

function sendMessage() {
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    if (!message || !chatSessionId) return;

    // Optimistic append
    appendMessage(message, 'guest');
    input.value = '';

    fetch('api/chat_api.php?action=send_message', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            session_id: chatSessionId,
            sender_type: 'guest',
            message: message
        })
    });
}

function startPolling() {
    if (chatPollInterval) clearInterval(chatPollInterval);
    fetchMessages(); // First fetch immediately
    chatPollInterval = setInterval(fetchMessages, 3000);
}

function fetchMessages() {
    if (!chatSessionId) return;
    fetch(`api/chat_api.php?action=fetch_messages&session_id=${chatSessionId}&last_id=${lastMessageId}`)
    .then(res => res.json())
    .then(messages => {
        if (messages && messages.length > 0) {
            messages.forEach(msg => {
                if (msg.sender_type === 'admin') {
                    appendMessage(msg.message, 'admin', msg.id);
                }
                
                // If it's a guest message that I (the current tab) sent, it's inserted optimistically. 
                // However, filtering dupes by ID is safer.
                if (msg.sender_type === 'guest') {
                     // Check if not already in DOM (optional, but good for resume)
                     appendMessage(msg.message, 'guest', msg.id);
                }

                if (msg.id > lastMessageId) lastMessageId = msg.id;
            });
            scrollToBottom();
        }
    })
    .catch(e => console.error(e));
}

function appendMessage(text, sender, id = null) {
    const container = document.getElementById('messages-container');
    
    // Prevent dupes if ID is provided
    if (id && document.getElementById(`msg-${id}`)) return;

    const div = document.createElement('div');
    if (id) div.id = `msg-${id}`;
    
    div.className = sender === 'guest' ? 'flex justify-end' : 'flex justify-start';
    
    const bubble = document.createElement('div');
    
    if (sender === 'guest') {
        bubble.className = 'bg-blue-600 text-white rounded-2xl rounded-tr-sm px-5 py-3 max-w-[85%] shadow-md text-sm leading-relaxed';
    } else {
        bubble.className = 'bg-white text-gray-800 border border-gray-100 rounded-2xl rounded-tl-sm px-5 py-3 max-w-[85%] shadow-md text-sm leading-relaxed';
    }
    
    bubble.textContent = text;
    
    div.appendChild(bubble);
    container.appendChild(div);
    scrollToBottom();
}

function scrollToBottom() {
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
}
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
