<?php
require_once '../config.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

// সিক্রেট কী ছাড়া অ্যাডমিন লগইন পেজ দেখাবে না
$adminKey = defined('ADMIN_SECRET_KEY') ? ADMIN_SECRET_KEY : '';
if ($adminKey !== '' && (!isset($_GET['key']) || $_GET['key'] !== $adminKey)) {
    header("Location: ../index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!csrf_verify()) {
        $error = "Invalid security token. Please try again.";
    } else {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        $stmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "ভুল ইউজারনেম অথবা পাসওয়ার্ড!";
    }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | BOL Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .login-bg { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #312e81 100%); }
        .glass { background: rgba(255,255,255,0.03); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08); }
        .input-focus:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25); }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4); }
        .logo-glow { box-shadow: 0 0 40px rgba(59, 130, 246, 0.3); }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl flex flex-col lg:flex-row rounded-2xl overflow-hidden shadow-2xl bg-white min-h-[520px] lg:min-h-[580px]">
        <!-- Left: Branding -->
        <div class="lg:w-2/5 bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 p-8 lg:p-12 flex flex-col justify-between text-white">
            <div>
                <div class="mb-6 logo-glow rounded-xl overflow-hidden bg-white/10 flex items-center justify-center p-2" style="max-width: 140px;">
                    <?php
                    $logoPath = $settings['logo_path'] ?? '';
                    $logoWidth = (int)($settings['logo_width'] ?? 120);
                    if (!empty($logoPath) && file_exists('../' . $logoPath)):
                    ?>
                        <img src="../<?php echo htmlspecialchars($logoPath); ?>" alt="<?php echo htmlspecialchars($settings['site_name'] ?? 'BOL'); ?>" class="h-auto w-full object-contain" style="max-height: 80px; width: <?php echo min($logoWidth, 140); ?>px;">
                    <?php else: ?>
                        <div class="w-14 h-14 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                    <?php endif; ?>
                </div>
                <h1 class="text-2xl lg:text-3xl font-bold tracking-tight"><?php echo htmlspecialchars($settings['site_name'] ?? 'BOL'); ?></h1>
                <p class="text-blue-200/90 text-sm mt-2">এক জায়গা থেকে আপনার সাইট ম্যানেজ করুন</p>
            </div>
            <div class="mt-8 hidden lg:block">
                <p class="text-xs text-blue-200/70 uppercase tracking-wider font-medium mb-3">সুরক্ষিত অ্যাক্সেস</p>
                <div class="space-y-2 text-sm text-blue-100/80">
                    <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> রোল ভিত্তিক পারমিশন</p>
                    <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> সেশন সুরক্ষা</p>
                    <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> অ্যাক্টিভিটি ট্র্যাকিং</p>
                </div>
            </div>
        </div>

        <!-- Right: Form -->
        <div class="lg:w-3/5 p-8 lg:p-12 flex flex-col justify-center">
            <div class="max-w-sm mx-auto w-full">
                <div class="text-center lg:text-left mb-8">
                    <h2 class="text-xl font-semibold text-slate-800">আপনার অ্যাকাউন্টে সাইন ইন করুন</h2>
                    <p class="text-slate-500 text-sm mt-1">অ্যাডমিন প্যানেলে প্রবেশ করতে ইউজারনেম ও পাসওয়ার্ড দিন</p>
                </div>

                <?php if ($error): ?>
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3" role="alert">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-sm text-red-700"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-5">
                    <?php csrf_field(); ?>
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">ইউজারনেম</label>
                        <input type="text" id="username" name="username" required autocomplete="username"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-0 input-focus outline-none transition text-slate-800 placeholder-slate-400"
                            placeholder="ইউজারনেম লিখুন">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">পাসওয়ার্ড</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-0 input-focus outline-none transition text-slate-800 placeholder-slate-400"
                            placeholder="পাসওয়ার্ড লিখুন">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition-all duration-200 btn-login focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        লগইন করুন
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-400">© <?php echo date('Y'); ?> BOL. শুধুমাত্র অ্যাডমিন অ্যাক্সেস।</p>
                <p class="mt-3 text-center text-xs text-slate-500">Developed By — <a href="https://bengalbyte.com" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:text-blue-700 hover:underline font-medium">BengalByte Team</a></p>
            </div>
        </div>
    </div>
</body>
</html>
