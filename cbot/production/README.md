# Baizid Online (BOL) AI Chatbot

বায়েজিদ অনলাইন (BOL) এর জন্য একটি AI-চালিত চ্যাটবট সিস্টেম যা ISP কাস্টমার সাপোর্ট প্রদান করে।

## ফিচার সমূহ

- 💬 ফ্লোটিং চ্যাট উইজেট
- 🤖 AI-চালিত স্বয়ংক্রিয় উত্তর
- 🌐 বাংলা এবং ইংরেজি সাপোর্ট
- 🔒 নিরাপদ API এন্ডপয়েন্ট
- 📊 রেট লিমিটিং এবং সুরক্ষা
- 📱 রেসপন্সিভ ডিজাইন
- 📝 চ্যাট লগিং অপশন

## ফাইল সমূহ

```
cbot/
├── index.html          # মেইন ওয়েবসাইট এবং চ্যাট উইজেট
├── ai-chat.php         # API এন্ডপয়েন্ট
├── config.php          # কনফিগারেশন ফাইল
├── chat_logs.txt       # চ্যাট লগ (অটো-জেনারেটেড)
└── README.md          # এই ফাইল
```

## ইনস্টলেশন

### ১. প্রয়োজনীয়তা

- PHP 7.4 বা উচ্চতর
- cURL এক্সটেনশন
- ওয়েব সার্ভার (Apache/Nginx)
- ইন্টারনেট সংযোগ

### ২. সেটআপ

1. **ফাইলগুলো আপলোড করুন:**
   ```bash
   # ফাইলগুলো আপনার ওয়েব সার্ভারে আপলোড করুন
   # উদাহরণ: /var/www/html/bol-chatbot/
   ```

2. **পারমিশন সেট করুন:**
   ```bash
   chmod 755 index.html
   chmod 644 ai-chat.php
   chmod 600 config.php  # নিরাপত্তার জন্য
   ```

3. **config.php কনফিগার করুন:**
   ```php
   // AI_API_KEY আপডেট করুন
   define('AI_API_KEY', 'your-actual-api-key-here');
   ```

### ৩. API কী সেটআপ

#### OpenAI API ব্যবহার করতে:
1. OpenAI ওয়েবসাইটে একাউন্ট তৈরি করুন
2. API কী জেনারেট করুন
3. `config.php` এ API কী যোগ করুন

#### বিকল্প AI প্রোভাইডার:

**OpenRouter (বিনামূল্যে অপশন আছে):**
```php
define('AI_API_KEY', 'your-openrouter-api-key');
define('AI_API_URL', 'https://openrouter.ai/api/v1/chat/completions');
define('AI_MODEL', 'meta-llama/llama-3.2-3b-instruct:free');
```

**Groq (দ্রুত এবং সস্তা):**
```php
define('AI_API_KEY', 'your-groq-api-key');
define('AI_API_URL', 'https://api.groq.com/openai/v1/chat/completions');
define('AI_MODEL', 'llama3-8b-8192');
```

## ব্যবহার

১. ওয়েবসাইটে `index.html` খুলুন
২. নিচের ডান কোণায় চ্যাট আইকনে ক্লিক করুন
৩. আপনার প্রশ্ন লিখুন এবং Enter চাপুন

## নিরাপত্তা

- API কী সার্ভার-সাইডে সংরক্ষিত
- IP-ভিত্তিক রেট লিমিটিং (১০ রিকোয়েস্ট/মিনিট)
- ইনপুট স্যানিটাইজেশন
- XSS প্রতিরোধ

## কাস্টমাইজেশন

### চ্যাট উইজেট স্টাইল
`index.html` এ CSS ক্লাসগুলো মডিফাই করুন:
```css
.chat-widget {
    bottom: 20px;
    right: 20px;
    /* আপনার পছন্দমতো পরিবর্তন করুন */
}
```

### AI বিহেভিয়র
`ai-chat.php` এ সিস্টেম প্রম্পট মডিফাই করুন:
```php
$systemPrompt = "You are an AI customer support assistant...";
```

## হোস্টিং রেকোমেন্ডেশন

### শেয়ার্ড হোস্টিং
- PHP 7.4+ সাপোর্ট থাকতে হবে
- cURL এক্সটেনশন সক্রিয় থাকতে হবে
- ফাইল পারমিশন সঠিকভাবে সেট করতে হবে

### VPS হোস্টিং
```bash
# Apache ইনস্টল
sudo apt update
sudo apt install apache2 php-curl

# Nginx + PHP-FPM
sudo apt install nginx php-fpm php-curl
```

## ট্রাবলশুটিং

### সাধারণ সমস্যা

**১. চ্যাট কাজ করছে না:**
- PHP এরর লগ চেক করুন
- API কী সঠিক কিনা যাচাই করুন
- cURL এক্সটেনশন সক্রিয় কিনা দেখুন

**২. API এরর:**
```bash
# PHP ইনফো চেক করুন
php -m | grep curl

# cURL টেস্ট
curl -I https://api.openai.com
```

**৩. পারমিশন ইস্যু:**
```bash
# ফাইল পারমিশন চেক করুন
ls -la config.php
# সঠিক পারমিশন: 600
chmod 600 config.php
```

### ডিবাগিং

`config.php` এ ডিবাগ মোড সক্রিয় করুন:
```php
define('DEBUG_MODE', true);
define('SHOW_ERRORS', true);
```

## পারফরমেন্স অপ্টিমাইজেশন

১. **ক্যাশিং:** ফ্রিকোয়েন্ট রিকোয়েস্টের জন্য ক্যাশ ব্যবহার করুন
২. **CDN:** স্ট্যাটিক ফাইলের জন্য CDN ব্যবহার করুন
৩. **কম্প্রেশন:** Gzip কম্প্রেশন সক্রিয় করুন

## লগ ম্যানেজমেন্ট

চ্যাট লগ ফাইল `chat_logs.txt` এ সংরক্ষিত হয়:
```bash
# লগ ফাইল রোটেশন
logrotate -f /etc/logrotate.d/bol-chatbot

# লগ দেখুন
tail -f chat_logs.txt
```

## ফিউচার এনহ্যান্সমেন্ট

- 📊 অ্যানালিটিক্স ড্যাশবোর্ড
- 📧 ইমেল নোটিফিকেশন
- 🗄️ ডেটাবেস ইন্টিগ্রেশন
- 🔐 ইউজার অথেনটিকেশন
- 🌐 মাল্টি-ল্যাঙ্গুয়েজ সাপোর্ট

## সাপোর্ট

সমস্যা হলে অথবা প্রশ্ন থাকলে:
- ইমেল: support@baizidonline.com
- ফোন: আপনার সাপোর্ট নম্বর
- ওয়েবসাইট: www.baizidonline.com

## লাইসেন্স

এই সফটওয়্যারটি Baizid Online (BOL) এর জন্য তৈরি করা হয়েছে।

---

**বিঃদ্র:** প্রোডাকশনে ব্যবহারের আগে অবশ্যই API কী এবং নিরাপত্তা সেটিংস যাচাই করুন।