<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-64 bg-[#343a40] text-gray-300 h-screen hidden md:block flex-shrink-0 transition-all duration-300 flex flex-col z-40 overflow-hidden" id="sidebar">
    <!-- Logo + Name: উপরে fix, scroll করলেও নড়বে না -->
    <div class="p-4 border-b border-gray-600 flex items-center gap-3 flex-shrink-0 bg-[#343a40]">
        <div class="h-8 w-8 bg-blue-500 rounded flex items-center justify-center text-white font-bold text-lg">B</div>
        <span class="text-lg font-semibold text-white tracking-wide">BOL</span>
    </div>

    <!-- Menu: শুধু এই অংশ স্ক্রল হবে -->
    <div class="sidebar-menu-scroll p-4 flex-1 overflow-y-auto overflow-x-hidden" style="min-height: 0;">
        <div class="flex items-center gap-3 mb-6 p-2 bg-[#3f474e] rounded-lg">
            <div class="h-8 w-8 rounded-full bg-gray-500 flex items-center justify-center text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 007-7z"></path></svg>
            </div>
            <span class="text-sm font-medium text-white max-w-[120px] truncate"><?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?></span>
        </div>

        <nav class="space-y-1">
            <!-- Dashboard -->
            <?php if (has_permission('dashboard')): ?>
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'dashboard.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Dashboard</span>
            </a>
            <?php endif; ?>

            <!-- Orders -->
            <a href="orders.php" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'orders.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span>Orders</span>
            </a>

            <!-- Content Management Header -->
            <p class="px-4 mt-6 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Content</p>

            <!-- Hero Slides -->
            <?php if (has_permission('hero')): ?>
            <a href="hero.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'hero.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Hero Slides</span>
            </a>
            <?php endif; ?>

            <!-- Packages with Submenu -->
            <?php if (has_permission('packages')): ?>
            <div class="relative">
                <button onclick="toggleSubmenu('packagesSubmenu')" class="flex items-center justify-between w-full gap-3 px-4 py-2.5 rounded-lg transition-colors hover:bg-[#494e53] hover:text-white">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span>Packages</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200" id="packagesSubmenuIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                
                <div id="packagesSubmenu" class="hidden mt-1 ml-4 space-y-1 border-l-2 border-gray-600 pl-2">
                    <a href="packages.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'packages.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <span class="text-sm">Manage Packages</span>
                    </a>
                    <a href="package_comparison.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'package_comparison.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span class="text-sm">Package Comparison</span>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Services -->
            <?php if (has_permission('services')): ?>
            <a href="services.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'services.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                <span>Services</span>
            </a>
            <?php endif; ?>

            <!-- Features -->
            <?php if (has_permission('features')): ?>
            <a href="features.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'features.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                <span>Features</span>
            </a>
            <?php endif; ?>

            <!-- Offers -->
            <a href="offers.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'offers.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                <span>Offers</span>
            </a>

            <!-- কর্পোরেট ক্লায়েন্ট লোগো -->
            <a href="client_logos.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'client_logos.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span>কর্পোরেট ক্লায়েন্ট লোগো</span>
            </a>

            <!-- Popup Ad Modal -->
            <a href="ad_modal.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'ad_modal.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                <span>Popup Ad</span>
            </a>
            
             <!-- Coverage -->
             <?php if (has_permission('coverage')): ?>
             <a href="coverage.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'coverage.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Coverage Areas</span>
            </a>
            <?php endif; ?>
            
            <!-- Client Portal -->
            <?php if (has_permission('settings')): ?>
            <a href="client_portal.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'client_portal.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>Client Portal</span>
            </a>
            <?php endif; ?>
            
            <!-- Payment Settings (submenu) -->
            <?php if (has_permission('settings')): ?>
            <div class="relative">
                <button type="button" onclick="toggleSubmenu('paymentSubmenu')" class="flex items-center justify-between w-full gap-3 px-4 py-2.5 rounded-lg transition-colors hover:bg-[#494e53] hover:text-white">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        <span>Payment Settings</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200 flex-shrink-0" id="paymentSubmenuIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="paymentSubmenu" class="hidden mt-1 ml-4 space-y-1 border-l-2 border-gray-600 pl-2">
                    <a href="payment_settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'payment_settings.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        <span class="text-sm">Payment Settings</span>
                    </a>
                    <a href="bkash_settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'bkash_settings.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="text-sm">bKash Gateway</span>
                    </a>
                    <a href="nagad_settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'nagad_settings.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="text-sm">Nagad Gateway</span>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- System Header -->
            <p class="px-4 mt-6 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">System</p>

            <!-- Page Manager with Submenu -->
            <?php if (has_permission('pages')): ?>
            <div class="relative">
                <button onclick="toggleSubmenu('pageManagerSubmenu')" class="flex items-center justify-between w-full gap-3 px-4 py-2.5 rounded-lg transition-colors hover:bg-[#494e53] hover:text-white">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Page Manager</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200 flex-shrink-0" id="pageManagerSubmenuIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                
                <div id="pageManagerSubmenu" class="hidden mt-1 ml-4 space-y-1 border-l-2 border-gray-600 pl-2">
                    <a href="pages.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'pages.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-sm">Manage Pages</span>
                    </a>
                    <a href="legal_pages.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'legal_pages.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span class="text-sm">Legal Pages</span>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Menu Manager -->
            <?php if (has_permission('menu')): ?>
            <a href="menu.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'menu.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <span>Menu Manager</span>
            </a>
            <?php endif; ?>

            <!-- Messages -->
            <?php if (has_permission('messages')): ?>
            <a href="messages.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'messages.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                <span>Messages</span>
            </a>
            <?php endif; ?>

            <!-- Live Chat -->
            <?php if (has_permission('messages')): ?>
            <a href="chat.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'chat.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <div class="relative">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                    <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-green-500 ring-2 ring-white animate-pulse"></span>
                </div>
                <span>Live Chat</span>
            </a>
            <!-- AI অফ-টপিক প্রশ্ন -->
            <a href="ai_forwarded.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'ai_forwarded.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                <span>AI অফ-টপিক প্রশ্ন</span>
            </a>
            <!-- AI চ্যাট ট্রেনিং -->
            <a href="ai_chat_training.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'ai_chat_training.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span>AI চ্যাট ট্রেনিং</span>
            </a>
            <?php endif; ?>

            <!-- Settings -->
            <?php if (has_permission('settings')): ?>
            <a href="settings.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'settings.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Site Settings</span>
            </a>
            
            <a href="contact_settings.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'contact_settings.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>Contact Settings</span>
            </a>
            <?php endif; ?>
            
            <!-- User & Role Management with Submenu -->
            <div class="relative">
                <button onclick="toggleSubmenu('usersSubmenu')" class="flex items-center justify-between w-full gap-3 px-4 py-2.5 rounded-lg transition-colors hover:bg-[#494e53] hover:text-white">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>Users</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200" id="usersSubmenuIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                
                <div id="usersSubmenu" class="hidden mt-1 ml-4 space-y-1 border-l-2 border-gray-600 pl-2">
                    <a href="users.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'users.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="text-sm">Manage Users</span>
                    </a>
                    <a href="role_settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors <?php echo $current_page == 'role_settings.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span class="text-sm">Role Settings</span>
                    </a>
                </div>
            </div>

            <!-- My Profile -->
            <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors <?php echo $current_page == 'profile.php' ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-[#494e53] hover:text-white'; ?> mt-6">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>My Profile</span>
            </a>

            <!-- Logout -->
            <a href="logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-colors hover:bg-red-600 hover:text-white mt-10 text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Logout</span>
            </a>

            <!-- App Version -->
            <p class="px-4 py-3 mt-4 pt-4 border-t border-gray-600 text-xs text-gray-500" title="Application version">v<?php echo defined('APP_VERSION') ? htmlspecialchars(APP_VERSION) : '1.0.0'; ?></p>
        </nav>
    </div>
</aside>

<script>
function toggleSubmenu(submenuId) {
    const submenu = document.getElementById(submenuId);
    const icon = document.getElementById(submenuId + 'Icon');
    
    if (submenu.classList.contains('hidden')) {
        submenu.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        submenu.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}

// Auto-open submenu if current page is in it
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = <?php echo json_encode($current_page, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    
    // Auto-open Packages submenu
    if (currentPage === 'packages.php' || currentPage === 'package_comparison.php') {
        const packagesSubmenu = document.getElementById('packagesSubmenu');
        const packagesIcon = document.getElementById('packagesSubmenuIcon');
        if (packagesSubmenu && packagesIcon) {
            packagesSubmenu.classList.remove('hidden');
            packagesIcon.style.transform = 'rotate(180deg)';
        }
    }
    
    // Auto-open Users submenu
    if (currentPage === 'users.php' || currentPage === 'role_settings.php') {
        const usersSubmenu = document.getElementById('usersSubmenu');
        const usersIcon = document.getElementById('usersSubmenuIcon');
        if (usersSubmenu && usersIcon) {
            usersSubmenu.classList.remove('hidden');
            usersIcon.style.transform = 'rotate(180deg)';
        }
    }
    
    // Auto-open Payment submenu
    if (currentPage === 'payment_settings.php' || currentPage === 'bkash_settings.php' || currentPage === 'nagad_settings.php') {
        const paymentSubmenu = document.getElementById('paymentSubmenu');
        const paymentIcon = document.getElementById('paymentSubmenuIcon');
        if (paymentSubmenu && paymentIcon) {
            paymentSubmenu.classList.remove('hidden');
            paymentIcon.style.transform = 'rotate(180deg)';
        }
    }

    // Auto-open Page Manager submenu
    if (currentPage === 'pages.php' || currentPage === 'legal_pages.php') {
        const pageManagerSubmenu = document.getElementById('pageManagerSubmenu');
        const pageManagerIcon = document.getElementById('pageManagerSubmenuIcon');
        if (pageManagerSubmenu && pageManagerIcon) {
            pageManagerSubmenu.classList.remove('hidden');
            pageManagerIcon.style.transform = 'rotate(180deg)';
        }
    }
});
</script>
