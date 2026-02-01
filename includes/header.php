<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5, viewport-fit=cover">
    <title><?php echo htmlspecialchars($settings['site_name']); ?> | সেরা ইন্টারনেট সেবা</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;600;700&family=Inter:wght@300;400;600;700&family=Poppins:wght@300;400;600;700&family=Roboto:wght@300;400;500;700&family=Tiro+Bangla&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: '<?php echo htmlspecialchars($settings['site_font'] ?? 'Hind Siliguri'); ?>', sans-serif !important;
            color: <?php echo htmlspecialchars($settings['body_text_color'] ?? '#374151'); ?>;
        }
        h1, h2, h3, h4, h5, h6, .font-bold {
            color: <?php echo htmlspecialchars($settings['heading_text_color'] ?? '#1f2937'); ?>;
        }
        /* Offers nav button – auto color blink */
        @keyframes offers-blink {
            0%, 100% { background-color: #eab308; color: #1e3a8a; box-shadow: 0 0 0 0 rgba(234, 179, 8, 0.5); }
            25% { background-color: #f59e0b; color: #1e1b4b; box-shadow: 0 0 12px 2px rgba(245, 158, 11, 0.6); }
            50% { background-color: #22c55e; color: #fff; box-shadow: 0 0 12px 2px rgba(34, 197, 94, 0.6); }
            75% { background-color: #3b82f6; color: #fff; box-shadow: 0 0 12px 2px rgba(59, 130, 246, 0.6); }
        }
        .nav-offers-btn {
            animation: offers-blink 3s ease-in-out infinite;
        }
        .nav-offers-btn:hover {
            animation: offers-blink 1.5s ease-in-out infinite;
        }
        .offer-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.5rem;
            height: 1.25rem;
            padding: 0 0.35rem;
            margin-left: 0.35rem;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1;
            border-radius: 9999px;
            background: rgba(0,0,0,0.25);
            color: #fff;
        }
        .offer-count-badge.count-1 {
            background: #dc2626;
            color: #fff;
        }
        /* Mobile navbar – জাভাস্ক্রিপ্ট দিয়ে মেনু খুলে/বন্ধ */
        @media (max-width: 1023px) {
            #mobile-menu { display: none !important; -webkit-overflow-scrolling: touch; }
            #mobile-menu.mobile-open { display: flex !important; }
        }
        @media (min-width: 1024px) {
            #mobile-menu { display: none !important; }
        }
        #menu-btn { touch-action: manipulation; -webkit-tap-highlight-color: transparent; user-select: none; cursor: pointer; }
        body.mobile-menu-open { overflow: hidden !important; position: fixed !important; width: 100% !important; left: 0; right: 0; }
    </style>
</head>
<?php
// Fetch Menu Items
try {
    $stmt = $pdo->query("
        SELECT m.*, p.slug as page_slug 
        FROM menu_items m 
        LEFT JOIN pages p ON m.page_id = p.id 
        WHERE m.is_active=1 
        ORDER BY m.display_order ASC
    ");
    $menuItems = $stmt->fetchAll();
} catch (PDOException $e) {
    $menuItems = [];
}

// Offers count (for nav badge)
$offersCount = 0;
try {
    $offersCount = (int) $pdo->query("SELECT COUNT(*) FROM offers WHERE is_active = 1")->fetchColumn();
} catch (PDOException $e) {
    $offersCount = 0;
}
?>
<body class="bg-gray-50 overflow-x-hidden">

    <nav id="main-nav" class="relative p-3 sm:p-4 text-white shadow-lg sticky top-0 z-50 transition-colors duration-300 overflow-visible" style="background-color: <?php echo htmlspecialchars($settings['navbar_color'] ?? '#1e3a8a'); ?>">
        <div class="container mx-auto flex justify-between items-center gap-2 min-w-0">
            <div>
                <a href="index.php" class="flex items-center gap-3">
                    <?php 
                    $logoPath = $settings['logo_path'];
                    if (!empty($logoPath) && file_exists($logoPath)): 
                    ?>
                        <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="<?php echo htmlspecialchars($settings['site_name']); ?>" class="h-auto object-contain max-w-[130px] sm:max-w-none" style="width: <?php echo (int)($settings['logo_width'] ?? 150); ?>px; max-width: 100%;">
                    <?php else: ?>
                        <div class="flex flex-col">
                            <h1 class="text-2xl md:text-3xl font-bold text-yellow-400 leading-tight"><?php echo htmlspecialchars($settings['site_name']); ?></h1>
                            <p class="text-[10px] text-blue-200"><?php echo htmlspecialchars($settings['site_tagline']); ?></p>
                        </div>
                    <?php endif; ?>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <ul class="hidden lg:flex space-x-6 items-center font-semibold">
                <?php foreach ($menuItems as $item): 
                    $href = ($item['type'] == 'page' && !empty($item['page_slug'])) 
                        ? 'page.php?slug=' . $item['page_slug'] 
                        : $item['url'];
                    $isOffers = (strpos($href, 'offers.php') !== false);
                    $isButtonStyle = !$isOffers && (strpos($item['title'], 'পোর্টাল') !== false || strpos($item['title'], 'পেমেন্ট') !== false);
                ?>
                    <li>
                        <?php if ($isOffers): ?>
                        <a href="<?php echo htmlspecialchars($href); ?>" class="nav-offers-btn px-4 py-2 rounded-lg inline-flex items-center font-semibold">
                            <?php echo htmlspecialchars($item['title']); ?>
                            <span class="offer-count-badge"><?php echo $offersCount; ?></span>
                        </a>
                        <?php else: ?>
                        <a href="<?php echo htmlspecialchars($href); ?>" class="<?php echo $isButtonStyle ? 'bg-yellow-500 text-blue-900 px-4 py-2 rounded-lg hover:bg-white transition shadow-md inline-block' : 'hover:text-yellow-300 transition'; ?>">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <button type="button" id="menu-btn" class="lg:hidden text-3xl text-yellow-400 p-3 -mr-2 cursor-pointer select-none inline-flex items-center justify-center rounded hover:bg-white/10 border-0 bg-transparent" aria-label="মেনু খুলুন">☰</button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu-panel lg:hidden flex flex-col absolute left-0 right-0 top-full w-full p-6 space-y-4 shadow-2xl border-t border-blue-800 z-[99] max-h-[calc(100vh-4rem)] overflow-y-auto" style="background-color: <?php echo htmlspecialchars($settings['navbar_color'] ?? '#1e3a8a'); ?>">
            <button type="button" id="menu-close-btn" class="self-end text-yellow-400 hover:text-white cursor-pointer text-sm font-bold mb-2 lg:hidden bg-transparent border-0 p-2">✕ বন্ধ</button>
            <?php foreach ($menuItems as $item): 
                 $href = ($item['type'] == 'page' && !empty($item['page_slug'])) 
                        ? 'page.php?slug=' . $item['page_slug'] 
                        : $item['url'];
                 $isOffers = (strpos($href, 'offers.php') !== false);
            ?>
                <?php if ($isOffers): ?>
                <a href="<?php echo htmlspecialchars($href); ?>" class="nav-offers-btn text-lg border-b border-blue-400/30 pb-2 px-4 py-2 rounded-lg inline-flex items-center font-semibold">
                    <?php echo htmlspecialchars($item['title']); ?>
                    <span class="offer-count-badge<?php echo $offersCount === 1 ? ' count-1' : ''; ?>"><?php echo $offersCount; ?></span>
                </a>
                <?php else: ?>
                <a href="<?php echo htmlspecialchars($href); ?>" class="text-lg border-b border-blue-400/30 pb-2 hover:text-yellow-300 transition">
                    <?php echo htmlspecialchars($item['title']); ?>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </nav>
    <script>
    (function(){
        var btn = document.getElementById('menu-btn');
        var closeBtn = document.getElementById('menu-close-btn');
        var menu = document.getElementById('mobile-menu');
        if (!btn || !menu) return;
        function openMenu() {
            menu.classList.add('mobile-open');
            document.body.setAttribute('data-scroll-y', window.scrollY || window.pageYOffset);
            document.body.style.top = -(window.scrollY || window.pageYOffset) + 'px';
            document.body.classList.add('mobile-menu-open');
        }
        function closeMenu() {
            menu.classList.remove('mobile-open');
            document.body.classList.remove('mobile-menu-open');
            document.body.style.top = '';
            var y = document.body.getAttribute('data-scroll-y');
            if (y !== null && y !== '') window.scrollTo(0, parseInt(y, 10));
        }
        function toggleMenu(e) { if (e) e.preventDefault(); menu.classList.contains('mobile-open') ? closeMenu() : openMenu(); }
        btn.addEventListener('click', toggleMenu);
        if (closeBtn) closeBtn.addEventListener('click', function(e){ e.preventDefault(); closeMenu(); });
        menu.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', closeMenu); });
    })();
    </script>