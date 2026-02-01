    <footer id="contact" class="relative bg-[#0f172a] text-white pt-20 sm:pt-24 pb-8 px-4 overflow-x-hidden overflow-y-visible">
        <!-- উপরের কার্ভ – কনটেন্ট থেকে ফুটারে মসৃণ ট্রানজিশন -->
        <div class="absolute left-0 right-0 w-full pointer-events-none z-10" style="top: 0; transform: translateY(-50%);">
            <svg class="w-full block h-14 sm:h-20" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 100H1440V45Q720 5 0 45V100Z" fill="#0f172a"/>
            </svg>
        </div>
        <div class="container mx-auto relative z-10 grid grid-cols-1 md:grid-cols-4 gap-8 sm:gap-12 border-b border-gray-700 pb-10 sm:pb-12">
            <div class="space-y-4">
                <h3 class="text-2xl font-bold text-yellow-400"><?php echo htmlspecialchars($settings['site_name']); ?></h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($settings['footer_text'])); ?>
                </p>
                <?php
                $footerLogoPath = $settings['logo_path'] ?? '';
                $footerLogoWidth = (int)($settings['logo_width'] ?? 140);
                if (!empty($footerLogoPath) && file_exists($footerLogoPath)): ?>
                <a href="index.php" class="inline-block mt-2">
                    <img src="<?php echo htmlspecialchars($footerLogoPath); ?>" alt="<?php echo htmlspecialchars($settings['site_name']); ?>" class="h-auto object-contain" style="max-width: <?php echo $footerLogoWidth; ?>px; width: 100%;">
                </a>
                <?php endif; ?>
                <div class="flex space-x-4 pt-2">
                    <?php if(!empty($settings['facebook_url']) && $settings['facebook_url'] != '#'): ?>
                    <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" class="w-10 h-10 bg-blue-600 flex items-center justify-center rounded-full hover:bg-yellow-500 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.954v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <?php endif; ?>
                    <?php if(!empty($settings['youtube_url']) && $settings['youtube_url'] != '#'): ?>
                    <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" target="_blank" class="w-10 h-10 bg-red-600 flex items-center justify-center rounded-full hover:bg-yellow-500 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-6 border-l-4 border-yellow-500 pl-3">প্রয়োজনীয় লিঙ্ক</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="package.php" class="hover:text-yellow-400 transition">প্যাকেজসমূহ</a></li>
                    <li><a href="#" class="hover:text-yellow-400 transition">বিল পেমেন্ট</a></li>
                    <li><a href="#" class="hover:text-yellow-400 transition">সেলফ কেয়ার পোর্টাল</a></li>
                    <li><a href="#" class="hover:text-yellow-400 transition">স্পিড টেস্ট</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-6 border-l-4 border-yellow-500 pl-3">যোগাযোগ</h4>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex items-start gap-3">
                        <span class="text-yellow-500">📍</span>
                        <span><?php echo nl2br(htmlspecialchars($settings['address'])); ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-yellow-500">📞</span>
                        <span><?php echo htmlspecialchars($settings['phone']); ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-yellow-500">📧</span>
                        <span><?php echo htmlspecialchars($settings['email']); ?></span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-6 border-l-4 border-yellow-500 pl-3">মেসেজ দিন</h4>
                
                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="mb-4 p-3 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg text-green-300 text-sm">
                    ✅ আপনার মেসেজ সফলভাবে পাঠানো হয়েছে! আমরা শীঘ্রই যোগাযোগ করব।
                </div>
                <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
                <div class="mb-4 p-3 bg-red-500 bg-opacity-20 border border-red-500 rounded-lg text-red-300 text-sm">
                    ❌ দুঃখিত! একটি সমস্যা হয়েছে। আবার চেষ্টা করুন।
                </div>
                <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'csrf'): ?>
                <div class="mb-4 p-3 bg-amber-500 bg-opacity-20 border border-amber-500 rounded-lg text-amber-200 text-sm">
                    ⚠ সিকিউরিটি টোকেন মেয়াদ উত্তীর্ণ। পেজ রিফ্রেশ করে আবার চেষ্টা করুন।
                </div>
                <?php endif; ?>
                
                <form class="space-y-3" action="process_contact.php" method="POST">
                    <?php if (function_exists('csrf_field')) { csrf_field(); } ?>
                    <input type="text" name="phone" placeholder="মোবাইল নম্বর" required class="w-full p-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-yellow-500 text-sm">
                    <textarea name="message" placeholder="আপনার এলাকা বা প্রশ্ন" required class="w-full p-3 bg-gray-800 border border-gray-700 rounded-lg h-20 focus:outline-none focus:border-yellow-500 text-sm"></textarea>
                    <button type="submit" class="w-full bg-yellow-500 text-blue-900 font-bold py-2 rounded-lg hover:bg-white transition">পাঠিয়ে দিন</button>
                </form>
            </div>
        </div>

        <div class="container mx-auto mt-8 flex flex-col md:flex-row justify-between items-center text-gray-500 text-sm text-center md:text-left gap-4 relative">
            <p class="break-words">© ২০২৬ বায়েজিদ অনলাইন | সর্বস্বত্ব সংরক্ষিত।</p>
            <div class="flex flex-wrap justify-center gap-4 sm:space-x-6 sm:gap-0 mt-0 md:mt-0">
                <a href="privacy.php" class="hover:text-white">প্রাইভেসি পলিসি</a>
                <a href="terms.php" class="hover:text-white">শর্তাবলী</a>
            </div>
        </div>
        <!-- Developed by - BengalByte Team -->
        <div class="container mx-auto mt-4 pt-4 border-t border-gray-800 text-center">
            <p class="text-gray-500 text-xs">Developed by — <a href="https://bengalbyte.com" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-yellow-400 transition hover:underline">BengalByte Team</a></p>
        </div>
    </footer>

    <?php
    $show_ad_modal = !empty($ad_modal['is_active']) && !empty($ad_modal['image_path']) && file_exists(__DIR__ . '/../' . $ad_modal['image_path']);
    if ($show_ad_modal):
        $ad_modal_image = htmlspecialchars($ad_modal['image_path']);
        $ad_modal_link = !empty($ad_modal['link_url']) ? htmlspecialchars($ad_modal['link_url']) : '';
    ?>
    <!-- Popup Ad Modal (সাইট ভিজিটে ইমেজ বিজ্ঞাপন) -->
    <div id="adModalOverlay" class="fixed inset-0 z-[100] hidden bg-black/70 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="বিজ্ঞাপন">
        <div class="relative max-w-4xl w-full max-h-[95vh] flex items-center justify-center">
            <button type="button" id="adModalClose" class="absolute -top-10 right-0 md:right-0 md:-top-12 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-gray-800 flex items-center justify-center shadow-lg transition" aria-label="বন্ধ করুন">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="bg-white rounded-xl overflow-hidden shadow-2xl w-full">
                <?php if ($ad_modal_link): ?>
                    <a href="<?php echo $ad_modal_link; ?>" target="_blank" rel="noopener" class="block">
                        <img src="<?php echo $ad_modal_image; ?>" alt="বিজ্ঞাপন" class="w-full h-auto max-h-[90vh] object-contain">
                    </a>
                <?php else: ?>
                    <img src="<?php echo $ad_modal_image; ?>" alt="বিজ্ঞাপন" class="w-full h-auto max-h-[90vh] object-contain">
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script>
    (function() {
        var key = 'ad_modal_closed';
        if (sessionStorage.getItem(key)) return;
        var overlay = document.getElementById('adModalOverlay');
        var closeBtn = document.getElementById('adModalClose');
        if (!overlay) return;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        function closeModal() {
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            sessionStorage.setItem(key, '1');
        }
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) closeModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
    })();
    </script>
    <?php endif; ?>

    <!-- AI Chatbot Widget (cbot) – ড্যাশবোর্ড টগল দিয়ে চালু/বন্ধ -->
    <?php
    $ai_chat_enabled = (int)($settings['ai_chat_enabled'] ?? 1);
    if ($ai_chat_enabled):
        $ai_chat_right = !empty($settings['live_chat_enabled']) ? 'right-24 sm:right-28' : 'right-4 sm:right-6';
    ?>
    <div id="ai-chat-widget" class="fixed bottom-4 <?php echo $ai_chat_right; ?> sm:bottom-6 z-40 font-sans">
        <!-- বট নোটিফিকেশন – সাইট ওপেন হলেই দেখাবে -->
        <div id="ai-chat-notification" class="absolute bottom-full right-0 mb-3 w-72 sm:w-80 bg-white p-4 rounded-xl shadow-xl border border-gray-100 transform opacity-0 translate-y-2 origin-bottom-right" style="transition: opacity 0.4s ease, transform 0.4s ease; pointer-events: none;">
            <div class="flex items-start gap-3">
                <span class="text-2xl flex-shrink-0">🖐</span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-700 font-medium leading-snug">BOL Online Support 24/7 – Ask your query here. 🖐</p>
                </div>
            </div>
            <button type="button" id="ai-chat-notification-close" class="absolute top-2 right-2 w-6 h-6 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-700 flex items-center justify-center text-sm font-bold transition pointer-events-auto" aria-label="বন্ধ করুন">×</button>
        </div>
        <!-- ফ্লোটিং বাটন -->
        <button type="button" id="ai-chat-toggle-btn" class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-br from-indigo-500 via-purple-600 to-violet-700 text-white flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110 hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-purple-300/50 ring-offset-2" aria-label="AI চ্যাট খুলুন">
            <span class="absolute inset-0 rounded-full bg-white/20 opacity-0 hover:opacity-100 transition-opacity"></span>
            <svg class="w-7 h-7 sm:w-8 sm:h-8 relative z-10 drop-shadow-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
        </button>
        <!-- চ্যাট প্যানেল -->
        <div id="ai-chat-panel" class="hidden absolute bottom-20 right-0 w-[calc(100vw-3rem)] max-w-[26rem] sm:w-96 md:w-[30rem] h-[520px] bg-white rounded-2xl overflow-hidden flex flex-col shadow-2xl ring-1 ring-black/5" style="box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25), 0 0 0 1px rgba(99,102,241,0.08);">
            <!-- হেডার -->
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-violet-600 p-4 text-white flex justify-between items-center shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    </div>
                    <div>
                        <span class="font-bold text-sm block">BOL Online Support 24/7</span>
                        <span class="text-xs text-white/80 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-300 animate-pulse"></span> অনলাইন</span>
                    </div>
                </div>
                <button type="button" id="ai-chat-close" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white text-lg font-light transition">×</button>
            </div>
            <!-- মেসেজ এরিয়া -->
            <div id="ai-chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 text-sm bg-gradient-to-b from-slate-50 to-gray-50/80">
                <div class="flex justify-start">
                    <div class="bg-white rounded-2xl rounded-tl-md px-4 py-3 max-w-[88%] shadow-md border border-indigo-100/80 text-gray-700 leading-relaxed">আসসালামু আলাইকুম! আমি BOL Online Support 24/7। প্যাকেজ, বিল, স্পিড বা সাপোর্ট সম্পর্কে জিজ্ঞাসা করুন।</div>
                </div>
            </div>
            <!-- টাইপিং ইন্ডিকেটর -->
            <div id="ai-chat-typing" class="hidden px-4 py-2 bg-slate-50/90 border-t border-gray-100">
                <span class="inline-flex gap-1.5"><span class="w-2.5 h-2.5 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span><span class="w-2.5 h-2.5 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span><span class="w-2.5 h-2.5 bg-violet-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span></span>
            </div>
            <!-- ইনপুট -->
            <div class="p-3 bg-white border-t border-gray-100 flex gap-2 items-center shrink-0">
                <input type="text" id="ai-chat-input" placeholder="মেসেজ লিখুন বা মাইক চাপুন..." class="flex-1 rounded-full border-2 border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-gray-400 transition">
                <button type="button" id="ai-chat-mic" class="w-10 h-10 rounded-full bg-gray-100 hover:bg-indigo-100 text-gray-600 hover:text-indigo-600 flex items-center justify-center border-2 border-gray-200 hover:border-indigo-300 transition shrink-0" title="ভয়েস দিয়ে লিখুন">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v0h14m0-4v4m-4 0v4m-4 0h8"></path></svg>
                </button>
                <button type="button" id="ai-chat-send" class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white flex items-center justify-center shadow-md hover:shadow-lg transition-all shrink-0">
                    <svg class="w-5 h-5 rotate-90 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </div>
        </div>
    </div>
    <script>
    (function() {
        var panel = document.getElementById('ai-chat-panel');
        var toggleBtn = document.getElementById('ai-chat-toggle-btn');
        var closeBtn = document.getElementById('ai-chat-close');
        var messagesEl = document.getElementById('ai-chat-messages');
        var inputEl = document.getElementById('ai-chat-input');
        var sendBtn = document.getElementById('ai-chat-send');
        var typingEl = document.getElementById('ai-chat-typing');
        var micBtn = document.getElementById('ai-chat-mic');
        var apiUrl = 'cbot/ai-chat.php';
        var minTypingMs = 2200;
        var wordTypingMs = 85;
        var CHAT_STORAGE_KEY = 'bol_ai_chat_history';

        function getChatHistory() {
            try {
                var raw = sessionStorage.getItem(CHAT_STORAGE_KEY);
                return raw ? JSON.parse(raw) : [];
            } catch (e) { return []; }
        }
        function saveChatHistory(arr) {
            try { sessionStorage.setItem(CHAT_STORAGE_KEY, JSON.stringify(arr)); } catch (e) {}
        }
        function pushToChatHistory(item) {
            var arr = getChatHistory();
            arr.push(item);
            saveChatHistory(arr);
        }

        function openPanel() {
            if (!panel) return;
            panel.classList.remove('hidden');
            if (inputEl) inputEl.focus();
            restoreChatHistory();
        }
        function restoreChatHistory() {
            if (!messagesEl) return;
            var history = getChatHistory();
            if (history.length === 0) return;
            var welcomeHtml = '<div class="flex justify-start"><div class="max-w-[88%]"><div class="bg-white rounded-2xl rounded-tl-md px-4 py-3 shadow-md border border-indigo-100/80 text-gray-700 leading-relaxed">আসসালামু আলাইকুম! আমি BOL Online Support 24/7। প্যাকেজ, বিল, স্পিড বা সাপোর্ট সম্পর্কে জিজ্ঞাসা করুন।</div></div></div>';
            messagesEl.innerHTML = welcomeHtml;
            history.forEach(function(item) {
                if (item.type === 'user') addMessage(item.text, true);
                else addBotMessageStatic(item.text, item.rich || null);
            });
            scrollBottom();
        }
        function addBotMessageStatic(text, rich) {
            if (!messagesEl) return;
            var wrap = document.createElement('div');
            wrap.className = 'flex justify-start gap-2';
            var inner = document.createElement('div');
            inner.className = 'max-w-[88%]';
            var label = document.createElement('p');
            label.className = 'text-xs font-medium mb-1 text-indigo-600 ml-1';
            label.textContent = 'BOL Online Support 24/7';
            var bubble = document.createElement('div');
            bubble.className = 'bg-white rounded-2xl rounded-tl-md px-4 py-3 shadow-md border border-indigo-100/80 text-gray-700';
            bubble.style.fontSize = '0.9375rem';
            bubble.style.lineHeight = '1.6';
            bubble.innerHTML = formatMessageText(text);
            inner.appendChild(label);
            inner.appendChild(bubble);
            if (rich) appendRich(inner, rich);
            wrap.appendChild(inner);
            messagesEl.appendChild(wrap);
        }
        function closePanel() { if (panel) panel.classList.add('hidden'); }
        function showTyping() { if (typingEl) typingEl.classList.remove('hidden'); }
        function hideTyping() { if (typingEl) typingEl.classList.add('hidden'); }
        function scrollBottom() { if (messagesEl) messagesEl.scrollTop = messagesEl.scrollHeight; }

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }
        function formatMessageText(str) {
            return escapeHtml(str).replace(/\n/g, '<br>');
        }
        function addMessage(text, isUser) {
            if (!messagesEl) return;
            var wrap = document.createElement('div');
            wrap.className = 'flex gap-2 ' + (isUser ? 'justify-end' : 'justify-start');
            var inner = document.createElement('div');
            inner.className = 'max-w-[88%]';
            var label = document.createElement('p');
            label.className = 'text-xs font-medium mb-1 ' + (isUser ? 'text-indigo-500 text-right mr-1' : 'text-indigo-600 ml-1');
            label.textContent = isUser ? 'You' : 'BOL Online Support 24/7';
            var bubble = document.createElement('div');
            bubble.className = isUser
                ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl rounded-tr-md px-4 py-2.5 shadow-md'
                : 'bg-white rounded-2xl rounded-tl-md px-4 py-3 shadow-md border border-indigo-100/80 text-gray-700';
            bubble.style.fontSize = '0.9375rem';
            bubble.style.lineHeight = '1.6';
            bubble.innerHTML = formatMessageText(text);
            inner.appendChild(label);
            inner.appendChild(bubble);
            wrap.appendChild(inner);
            messagesEl.appendChild(wrap);
            scrollBottom();
        }

        // বট রিপ্লাই: ওয়ার্ড বাই ওয়ার্ড টাইপিং + রিচ (বাটন, কার্ড)
        function addBotReplyWithTyping(replyText, rich, doneCallback) {
            if (!messagesEl) return;
            var wrap = document.createElement('div');
            wrap.className = 'flex justify-start gap-2';
            var inner = document.createElement('div');
            inner.className = 'max-w-[88%]';
            var label = document.createElement('p');
            label.className = 'text-xs font-medium mb-1 text-indigo-600 ml-1';
            label.textContent = 'BOL Online Support 24/7';
            var bubble = document.createElement('div');
            bubble.className = 'bg-white rounded-2xl rounded-tl-md px-4 py-3 shadow-md border border-indigo-100/80 text-gray-700';
            bubble.style.fontSize = '0.9375rem';
            bubble.style.lineHeight = '1.6';
            var contentDiv = document.createElement('div');
            contentDiv.className = 'ai-chat-reply-content';
            bubble.appendChild(contentDiv);
            inner.appendChild(label);
            inner.appendChild(bubble);
            wrap.appendChild(inner);
            messagesEl.appendChild(wrap);
            scrollBottom();

            var words = replyText.split(/\s+/);
            var idx = 0;
            function typeNext() {
                if (idx >= words.length) {
                    if (rich) appendRich(inner, rich);
                    pushToChatHistory({ type: 'bot', text: replyText, rich: rich || undefined });
                    if (typeof doneCallback === 'function') doneCallback();
                    scrollBottom();
                    return;
                }
                var w = words[idx];
                var span = document.createElement('span');
                span.textContent = w + (idx < words.length - 1 ? ' ' : '');
                contentDiv.appendChild(span);
                idx++;
                scrollBottom();
                setTimeout(typeNext, wordTypingMs);
            }
            typeNext();
        }

        function appendRich(inner, rich) {
            var container = document.createElement('div');
            container.className = 'mt-3 space-y-2';
            if (rich.buttons && rich.buttons.length) {
                rich.buttons.forEach(function(btn) {
                    var a = document.createElement('a');
                    a.href = btn.url;
                    a.className = 'inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-medium bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:from-indigo-600 hover:to-purple-700 shadow transition';
                    a.textContent = btn.label;
                    container.appendChild(a);
                });
            }
            if (rich.card && rich.card.title) {
                var card = document.createElement('div');
                card.className = 'rounded-xl border border-indigo-100 bg-gradient-to-br from-indigo-50/80 to-purple-50/80 p-3 text-left';
                card.innerHTML = '<p class="font-semibold text-indigo-800 text-sm">' + escapeHtml(rich.card.title) + '</p><p class="text-gray-600 text-xs mt-1">' + escapeHtml(rich.card.description || '') + '</p>';
                container.appendChild(card);
            }
            inner.appendChild(container);
        }

        function sendMessage() {
            var msg = inputEl && inputEl.value.trim();
            if (!msg) return;
            addMessage(msg, true);
            pushToChatHistory({ type: 'user', text: msg });
            inputEl.value = '';
            showTyping();
            var typingStart = Date.now();
            fetch(apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: msg })
            }).then(function(r) { return r.json(); }).then(function(data) {
                var text = data.success ? data.reply : 'দুঃখিত, একটি ত্রুটি হয়েছে। আবার চেষ্টা করুন।';
                var rich = data.rich || null;
                var elapsed = Date.now() - typingStart;
                var wait = Math.max(0, minTypingMs - elapsed);
                setTimeout(function() {
                    hideTyping();
                    addBotReplyWithTyping(text, rich);
                }, wait);
            }).catch(function() {
                var elapsed = Date.now() - typingStart;
                var wait = Math.max(0, minTypingMs - elapsed);
                setTimeout(function() {
                    hideTyping();
                    addBotReplyWithTyping('সার্ভারের সাথে সংযোগ করা যাচ্ছে না। পরে আবার চেষ্টা করুন।', null);
                }, wait);
            });
        }

        // ভয়েস ইনপুট (Speech-to-Text)
        if (micBtn) {
            var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (SpeechRecognition) {
                var recognition = new SpeechRecognition();
                recognition.continuous = false;
                recognition.lang = 'bn-BD';
                recognition.interimResults = false;
                micBtn.addEventListener('click', function() {
                    if (!inputEl) return;
                    try {
                        recognition.start();
                        micBtn.classList.add('bg-red-100', 'text-red-600', 'border-red-300');
                        micBtn.title = 'শুনছি... বলুন';
                    } catch (e) {}
                });
                recognition.onresult = function(event) {
                    var transcript = (event.results[0] && event.results[0][0]) ? event.results[0][0].transcript : '';
                    if (transcript && inputEl) inputEl.value = transcript;
                    micBtn.classList.remove('bg-red-100', 'text-red-600', 'border-red-300');
                    micBtn.title = 'ভয়েস দিয়ে লিখুন';
                };
                recognition.onend = recognition.onerror = function() {
                    micBtn.classList.remove('bg-red-100', 'text-red-600', 'border-red-300');
                    micBtn.title = 'ভয়েস দিয়ে লিখুন';
                };
            } else {
                micBtn.style.display = 'none';
            }
        }

        var notifEl = document.getElementById('ai-chat-notification');
        var notifClose = document.getElementById('ai-chat-notification-close');
        function showAiNotification() {
            if (notifEl && panel && panel.classList.contains('hidden')) {
                notifEl.style.opacity = '1';
                notifEl.style.transform = 'translateY(0)';
                notifEl.style.pointerEvents = 'auto';
            }
        }
        function hideAiNotification() {
            if (notifEl) {
                notifEl.style.opacity = '0';
                notifEl.style.transform = 'translateY(0.5rem)';
                notifEl.style.pointerEvents = 'none';
            }
        }
        if (openPanel) {
            var openPanelOriginal = openPanel;
            openPanel = function() {
                hideAiNotification();
                openPanelOriginal();
            };
        }
        if (toggleBtn) toggleBtn.addEventListener('click', openPanel);
        if (closeBtn) closeBtn.addEventListener('click', closePanel);
        if (notifClose) notifClose.addEventListener('click', hideAiNotification);
        if (sendBtn) sendBtn.addEventListener('click', sendMessage);
        if (inputEl) inputEl.addEventListener('keypress', function(e) { if (e.key === 'Enter') sendMessage(); });
        setTimeout(showAiNotification, 1500);
    })();
    </script>
    <?php endif; ?>

    <script src="js/script.js"></script>
</body>
</html>
