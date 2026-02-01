# BOL Application – Security Check Report

**তারিখ:** ২০২৬-০১-৩১  
**স্কোপ:** পুরো PHP/MySQL ওয়েব অ্যাপ্লিকেশন (পাবলিক পেজ, অ্যাডমিন, API)

---

## সারাংশ

| বিভাগ | অবস্থা | মন্তব্য |
|--------|--------|----------|
| SQL Injection | ✅ বেশিরভাগ ঠিক | Prepared statements ব্যবহার। কয়েক জায়গায় ফিক্স করা হয়েছে। |
| XSS (Cross-Site Scripting) | ⚠️ কয়েকটি ইস্যু | অ্যাডমিন লগইন এরর, প্যাকেজেস msg, সাইডবার JS – ফিক্স করা হয়েছে। |
| Authentication & Session | ✅ ঠিক | অ্যাডমিন পেজে সেশন চেক, পাসওয়ার্ড `password_verify`। |
| CSRF | ✅ প্রয়োগ করা হয়েছে | সব পাবলিক ও অ্যাডমিন ফর্মে CSRF টোকেন ও ভেরিফিকেশন যোগ করা হয়েছে। |
| File Upload | ✅ ঠিক | এক্সটেনশন ও ফাইলের নাম কন্ট্রোল; পাথ ট্রাভার্সাল রিস্ক কম। |
| API Security | ⚠️ আপডেট | Chat API-তে `sender_type` ভেরিফাই করা হয়েছে (অ্যাডমিন হলে সেশন চেক)। |
| Apply Scripts | ⚠️ সতর্কতা | `apply_*.php` পাবলিক – প্রডাকশনে ডিলিট বা প্রটেক্ট করুন। |
| Config / Errors | ⚠️ সতর্কতা | প্রডাকশনে DB এরর মেসেজ লুকিয়ে রাখুন। |

---

## ১. SQL Injection

- **process_contact.php, process_order.php, chat_api.php, admin CRUD:** Prepared statements ব্যবহার করা হয়েছে – **ঠিক আছে।**
- **debug_role.php:** `$_SESSION['admin_id']` কনক্যাট করে কুয়েরি – **ফিক্স করা হয়েছে** (prepared statement ব্যবহার)।

---

## ২. XSS (Cross-Site Scripting)

- **admin/index.php:** লগইন এরর `$error` সরাসরি `echo` – **ফিক্স করা হয়েছে** (`htmlspecialchars`)।
- **admin/packages.php:** `$_GET['msg']` সরাসরি আউটপুট – **ফিক্স করা হয়েছে** (`htmlspecialchars`)।
- **admin/includes/sidebar.php:** `$current_page` জাভাস্ক্রিপ্টে – **ফিক্স করা হয়েছে** (`htmlspecialchars`)।
- **page.php, terms.php, privacy.php:** `$page['content']` / `$content` র HTML হিসেবে আউটপুট – অ্যাডমিন কনটেন্টের জন্য স্বীকৃত রিস্ক; প্রডাকশনে HTML স্যানিটাইজার (যেমন HTML Purifier) ব্যবহারের পরামর্শ।

---

## ৩. Authentication & Access Control

- অ্যাডমিন পেজগুলো `includes/header.php` দিয়ে সেশন চেক করে – **ঠিক আছে।**
- লগইন: `password_verify()` ব্যবহার – **ঠিক আছে।**
- Role-based permissions (`has_permission()`) – **ঠিক আছে।**

---

## ৪. CSRF

- কোন ফর্মে CSRF টোকেন নেই। অ্যাডমিন ফর্ম (সেটিংস, অর্ডার স্ট্যাটাস, অফার এডিট ইত্যাদি) এবং পাবলিক ফর্ম (কন্টাক্ট, অর্ডার) এ টোকেন যোগ করার পরামর্শ।

---

## ৫. File Upload (অ্যাডমিন)

- অফারস, সেটিংস, হিরো ইত্যাদিতে: শুধু অ্যালাউড এক্সটেনশন (jpg, png, ইত্যাদি); ফাইলনাম `time()` + এক্সটেনশন – ইউজার ফাইলের নাম পাথে ব্যবহার হয় না। **পাথ ট্রাভার্সাল রিস্ক কম।**
- প্রডাকশনে: ফাইল টাইপ (MIME) ও সাইজ লিমিট চেক করার পরামর্শ।

---

## ৬. API (Chat API)

- **send_message:** ক্লায়েন্ট থেকে `sender_type` নেওয়া হচ্ছিল – গেস্ট ‘admin’ হিসেবে মেসেজ পাঠাতে পারত। **ফিক্স করা হয়েছে:** `sender_type === 'admin'` হলে `$_SESSION['admin_id']` চেক করা হয়।
- **fetch_messages, mark_read:** সেশন আইডি দিয়ে ডাটা – prepared statement ব্যবহার। মার্ক রিড শুধু অ্যাডমিনের জন্য রাখা ভালো (বর্তমানে যেকেউ সেশন আইডি জানলে কল করতে পারে)।

---

## ৭. Apply Scripts ও ডিবাগ

- `apply_*.php`, `debug*.php`, `fix_*.php` – ডাটাবেস/সেটআপ পরিবর্তন করে এবং পাবলিক ইউআরএল থেকে এক্সেসযোগ্য। **প্রডাকশনে:** এই স্ক্রিপ্টগুলো ডিলিট করুন অথবা IP/পাসওয়ার্ড দিয়ে প্রটেক্ট করুন।

---

## ৮. Config ও এরর হ্যান্ডলিং

- `config.php` এ DB কানেকশন ফেইল হলে `die()` এ র full message – প্রডাকশনে এরর লগ করুন, ইউজারকে জেনেরিক মেসেজ দেখান।

---

## ৯. যা করা হয়েছে (ফিক্স)

1. **admin/index.php** – লগইন এরর `htmlspecialchars($error)` দিয়ে আউটপুট।
2. **admin/debug_role.php** – UPDATE কুয়েরি prepared statement দিয়ে।
3. **admin/packages.php** – `$_GET['msg']` আউটপুটে `htmlspecialchars`।
4. **admin/includes/sidebar.php** – জাভাস্ক্রিপ্টে `$current_page` এর জন্য `htmlspecialchars`।
5. **api/chat_api.php** – `send_message` এ অ্যাডমিন হিসেবে পাঠানোর জন্য সেশন চেক।

---

## ১০. সুপারিশ (পরবর্তী ধাপ)

1. ~~সব গুরুত্বপূর্ণ ফর্মে CSRF টোকেন যোগ করা।~~ (করা হয়েছে)
2. কন্টাক্ট/অর্ডার ফর্মে রেট লিমিট (rate limiting) বা ক্যাপচা।
3. প্রডাকশনে `apply_*.php` ও ডিবাগ স্ক্রিপ্ট সুরক্ষিত বা সরানো।
4. প্রডাকশনে `display_errors = Off` এবং `log_errors = On`।
5. হেডার: `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY` (বা SAMEORIGIN প্রয়োজন হলে)।

---

*রিপোর্ট ও ফিক্সগুলো বর্তমান কোডবেস অনুযায়ী। নতুন ফিচার বা পেজ যোগ হলে আবার সিকিউরিটি রিভিউ নেওয়া ভালো।*
