<?php
// Ensure config is loaded
if (!defined('DB_HOST')) {
    // Attempt to load config if not already loaded (safe relative path)
    $configPath = dirname(__DIR__) . '/../config.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }
}

// Authentication Check
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
// Force Role Refresh (Ensure session is always in sync with DB)
if (isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT role FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $user_role = $stmt->fetchColumn();
    // Update session if different (or set if missing)
    if ($user_role) {
        $_SESSION['role'] = $user_role;
    } else {
        // If user deleted but session active? Destroy session?
        session_destroy();
        header("Location: index.php");
        exit();
    }
}

// Permission Helper
function has_permission($section) {
    global $pdo;
    $role = $_SESSION['role'] ?? 'manager';
    
    // System Engineer has full access
    if ($role === 'system_engineer') {
        return true;
    }

    // Check DB
    // Optimization: Cache permissions in session? For now, DB query is fine (low traffic)
    // Or simpler:
    // We can query once and store in session, but let's query for now to be dynamic
    
    $stmt = $pdo->prepare("SELECT can_access FROM role_permissions WHERE role = ? AND section = ?");
    $stmt->execute([$role, $section]);
    $perm = $stmt->fetchColumn();
    
    // If no specific permission row exists, default to DENY for managers, ALLOW for others? 
    // Let's default to FALSE if not found.
    return (bool) $perm;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOL Management System | Baizid Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Sidebar: লোগো fix, মেনু স্ক্রল */
        #sidebar { display: flex; flex-direction: column; }
        .sidebar-menu-scroll { -webkit-overflow-scrolling: touch; }
        .sidebar-menu-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-menu-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-menu-scroll::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 3px; }
        
        /* Animated Profile Picture Border */
        @keyframes rotate-gradient {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 5px rgba(59, 130, 246, 0.5), 0 0 10px rgba(147, 51, 234, 0.3); }
            50% { box-shadow: 0 0 10px rgba(59, 130, 246, 0.8), 0 0 20px rgba(147, 51, 234, 0.6); }
        }
        
        .profile-pic-animated {
            position: relative;
            display: inline-block;
        }
        
        .profile-pic-animated::before {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: linear-gradient(45deg, #3b82f6, #8b5cf6, #ec4899, #f59e0b, #3b82f6);
            background-size: 300% 300%;
            animation: rotate-gradient 3s linear infinite;
            z-index: -1;
        }
        
        .profile-pic-animated:hover {
            animation: pulse-glow 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-900 antialiased">

<div class="flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="bg-white border-b border-gray-200 px-3 sm:px-6 py-3 sm:py-3.5 flex items-center justify-between gap-2 sticky top-0 z-10 shadow-sm">
            <div class="flex items-center gap-2 min-w-0 flex-1">
                <button type="button" id="sidebar-toggle" class="md:hidden p-2 rounded-lg hover:bg-gray-100 text-gray-600" aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-bold text-gray-800 truncate">BOL Management System</h1>
                    <p class="text-xs text-gray-500 hidden sm:block">Manage Your Website</p>
                </div>
            </div>
            
            <!-- Profile Dropdown -->
            <div class="relative">
                <button id="profileDropdownBtn" class="flex items-center gap-2.5 hover:bg-gray-50 rounded-lg px-2.5 py-1.5 transition border border-gray-200">
                    <?php 
                    $current_user_stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
                    $current_user_stmt->execute([$_SESSION['admin_id']]);
                    $current_user = $current_user_stmt->fetch();
                    ?>
                    
                    <?php if ($current_user['profile_picture']): ?>
                        <span class="profile-pic-animated">
                            <img src="../<?php echo htmlspecialchars($current_user['profile_picture']); ?>" alt="Profile" class="w-9 h-9 rounded-full object-cover">
                        </span>
                    <?php else: ?>
                        <span class="profile-pic-animated">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                                <?php echo strtoupper(substr($current_user['username'], 0, 1)); ?>
                            </div>
                        </span>
                    <?php endif; ?>
                    
                    <div class="text-left hidden lg:block">
                        <p class="text-sm font-semibold text-gray-800 leading-tight"><?php echo htmlspecialchars($current_user['full_name'] ?: $current_user['username']); ?></p>
                        <p class="text-xs text-gray-500"><?php echo ucwords(str_replace('_', ' ', $current_user['role'])); ?></p>
                    </div>
                    
                    <svg class="w-4 h-4 text-gray-600 hidden lg:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                
                <!-- Dropdown Menu -->
                <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-72 sm:w-80 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden z-50">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-4 text-white">
                        <div class="flex items-center gap-3">
                            <?php if ($current_user['profile_picture']): ?>
                                <span class="profile-pic-animated">
                                    <img src="../<?php echo htmlspecialchars($current_user['profile_picture']); ?>" alt="Profile" class="w-16 h-16 rounded-full object-cover shadow-lg">
                                </span>
                            <?php else: ?>
                                <span class="profile-pic-animated">
                                    <div class="w-16 h-16 rounded-full bg-white bg-opacity-20 flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                                        <?php echo strtoupper(substr($current_user['username'], 0, 1)); ?>
                                    </div>
                                </span>
                            <?php endif; ?>
                            <div class="flex-1">
                                <p class="font-bold text-base leading-tight mb-1"><?php echo htmlspecialchars($current_user['full_name'] ?: $current_user['username']); ?></p>
                                <p class="text-xs text-blue-100">@<?php echo htmlspecialchars($current_user['username']); ?></p>
                                <span class="inline-block mt-1.5 px-2 py-0.5 text-xs font-semibold rounded-full bg-white bg-opacity-20 border border-white border-opacity-30">
                                    <?php echo ucwords(str_replace('_', ' ', $current_user['role'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($current_user['email'] || $current_user['phone']): ?>
                    <div class="p-3 bg-gray-50 border-b text-xs text-gray-600 space-y-1.5">
                        <?php if ($current_user['email']): ?>
                        <p class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span class="truncate"><?php echo htmlspecialchars($current_user['email']); ?></span>
                        </p>
                        <?php endif; ?>
                        <?php if ($current_user['phone']): ?>
                        <p class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <?php echo htmlspecialchars($current_user['phone']); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="p-2">
                        <a href="profile.php" class="flex items-center gap-3 px-3 py-2.5 rounded-md hover:bg-blue-50 transition text-gray-700 text-sm font-medium">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            My Profile
                        </a>
                        <a href="dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-md hover:bg-blue-50 transition text-gray-700 text-sm font-medium">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Dashboard
                        </a>
                        <a href="../index.php" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-md hover:bg-blue-50 transition text-gray-700 text-sm font-medium">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            Visit Website
                        </a>
                        <hr class="my-2">
                        <a href="logout.php" class="flex items-center gap-3 px-3 py-2.5 rounded-md hover:bg-red-50 transition text-red-600 text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>
        
        <script>
            // Profile dropdown toggle
            document.addEventListener('DOMContentLoaded', function() {
                const profileBtn = document.getElementById('profileDropdownBtn');
                const profileDropdown = document.getElementById('profileDropdown');
                
                if (profileBtn && profileDropdown) {
                    profileBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        profileDropdown.classList.toggle('hidden');
                    });
                    
                    // Close dropdown when clicking outside
                    document.addEventListener('click', (e) => {
                        if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                            profileDropdown.classList.add('hidden');
                        }
                    });
                }
            });
        </script>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-4 sm:p-6 relative min-w-0">
