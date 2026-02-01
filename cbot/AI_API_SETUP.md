# AI API কী কিভাবে যোগ করবেন

বায়েজিদ অনলাইন (BOL) AI চ্যাটবটে বাহ্যিক AI মডেল চালু করতে একটি API কী লাগে। কী যোগ করলে অ্যাডমিনের ট্রেনিং ডেটা অটোমেটিকভাবে মডেলের কনটেক্সটে যায়।

---

## ধাপ ১: কোন ফাইলে কী দেবেন

**ফাইল:** `cbot/config.php`

**কোন লাইন:** `define('AI_API_KEY', ...);` – এখানে কোটের ভেতরে আপনার আসল API কী লিখুন।

উদাহরণ:
```php
define('AI_API_KEY', 'sk-or-v1-abc123your-real-key-here');
```

- **খালি বা প্লেসহোল্ডার রাখলে:** শুধু অ্যাডমিনের কীওয়ার্ড ম্যাচ + বিল্ট-ইন উত্তর চলবে, বাহ্যিক AI কল হবে না।
- **আসল কী দিলে:** কীওয়ার্ড ম্যাচের পাশাপাশি বাকি প্রশ্নের জন্য AI API কল হবে এবং অ্যাডমিনের ট্রেনিং কনটেক্সটে যাবে।

---

## ধাপ ২: API কী কোথায় পাবেন

### অপশন ১ – OpenRouter (সহজ, বিনামূল্যে ট্রায়াল)

1. যান: https://openrouter.ai/
2. সাইন আপ / লগইন করুন।
3. **Keys** পেজে গিয়ে নতুন কী তৈরি করুন: https://openrouter.ai/keys
4. কী কপি করে `config.php` এ `AI_API_KEY` এর জায়গায় পেস্ট করুন।

`config.php` এ ইতিমধ্যে OpenRouter এর URL ও মডেল সেট আছে:
- `AI_API_URL` = `https://openrouter.ai/api/v1/chat/completions`
- `AI_MODEL` = `meta-llama/llama-3.2-3b-instruct:free`

শুধু **AI_API_KEY** টা বদলান।

---

### অপশন ২ – OpenAI (পেইড)

1. যান: https://platform.openai.com/
2. API Keys থেকে নতুন কী তৈরি করুন।
3. `config.php` এ এই তিনটা সেট করুন:

```php
define('AI_API_KEY', 'sk-your-openai-key-here');
define('AI_API_URL', 'https://api.openai.com/v1/chat/completions');
define('AI_MODEL', 'gpt-3.5-turbo');
```

---

### অপশন ৩ – Groq (দ্রুত, বিনামূল্যে টিয়ার)

1. যান: https://console.groq.com/
2. সাইন আপ করে **API Keys** থেকে কী নিন।
3. `config.php` এ এই তিনটা সেট করুন:

```php
define('AI_API_KEY', 'gsk_your-groq-key-here');
define('AI_API_URL', 'https://api.groq.com/openai/v1/chat/completions');
define('AI_MODEL', 'llama3-8b-8192');
```

---

## ধাপ ৩: সেভ ও টেস্ট

1. `cbot/config.php` সেভ করুন।
2. সাইটে গিয়ে AI চ্যাট খুলে একটা প্রশ্ন দিন (যে প্রশ্নের কীওয়ার্ড ট্রেনিংয়ে নেই)।
3. যদি API কী সঠিক হয় এবং নেট কাজ করছে তাহলে AI মডেল থেকে উত্তর আসবে।

---

## নিরাপত্তা

- **API কী কাউকে দেবেন না** এবং **Git/পাবলিক রিপোতে কখনো কমিট করবেন না।**
- সম্ভব হলে `config.php` ওয়েব রুটের বাইরে বা `.gitignore` এ রাখুন।

---

## সমস্যা হলে

- **চ্যাটে উত্তর আসে না (API অংশ):** কী সঠিক কিনা, নেট কানেকশন আছে কিনা চেক করুন। সার্ভার থেকে `https://openrouter.ai` বা আপনার প্রোভাইডার URL একসেস হতে হবে।
- **শুধু কীওয়ার্ড ম্যাচই চলে:** নিশ্চিত করুন `AI_API_KEY` এ প্লেসহোল্ডার (`1234567890` বা `আপনার-আসল-api-key`) নেই, আসল কী দেওয়া আছে।
