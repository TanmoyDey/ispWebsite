<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";
$error = "";

// Handle Profile Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);
    $new_password = trim($_POST['new_password']);
    
    $user_id = $_SESSION['admin_id'];
    
    // Handle profile picture upload with optimization
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_picture']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $upload_dir = '../uploads/profiles/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $newname = 'profile_' . $user_id . '_' . time() . '.jpg'; // Always save as JPG
            $upload_path = $upload_dir . $newname;
            
            // Load image
            $source = null;
            switch($ext) {
                case 'jpeg':
                case 'jpg':
                    $source = imagecreatefromjpeg($_FILES['profile_picture']['tmp_name']);
                    break;
                case 'png':
                    $source = imagecreatefrompng($_FILES['profile_picture']['tmp_name']);
                    break;
                case 'gif':
                    $source = imagecreatefromgif($_FILES['profile_picture']['tmp_name']);
                    break;
            }
            
            if ($source) {
                // Get original dimensions
                list($width, $height) = getimagesize($_FILES['profile_picture']['tmp_name']);
                
                // Calculate new dimensions (max 800x800, maintain aspect ratio)
                $max_size = 800;
                if ($width > $max_size || $height > $max_size) {
                    if ($width > $height) {
                        $new_width = $max_size;
                        $new_height = intval($height * ($max_size / $width));
                    } else {
                        $new_height = $max_size;
                        $new_width = intval($width * ($max_size / $height));
                    }
                } else {
                    $new_width = $width;
                    $new_height = $height;
                }
                
                // Create optimized image
                $optimized = imagecreatetruecolor($new_width, $new_height);
                imagecopyresampled($optimized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                
                // Save with 85% quality (good balance)
                imagejpeg($optimized, $upload_path, 85);
                
                // Free memory
                imagedestroy($source);
                imagedestroy($optimized);
                
                $profile_picture = 'uploads/profiles/' . $newname;
            }
        } else {
            $error = "Invalid image format. Use JPG, PNG, or GIF.";
        }
    }
    
    if (!$error) {
        // Build update query
        $sql = "UPDATE admins SET full_name=?, email=?, phone=?, bio=?";
        $params = [$full_name, $email, $phone, $bio];
        
        if ($profile_picture) {
            $sql .= ", profile_picture=?";
            $params[] = $profile_picture;
        }
        
        if ($new_password) {
            $sql .= ", password=?";
            $params[] = password_hash($new_password, PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id=?";
        $params[] = $user_id;
        
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            $message = "Profile updated successfully!";
        } else {
            $error = "Failed to update profile.";
        }
    }
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$user = $stmt->fetch();

require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">My Profile</h2>
        <p class="text-sm text-gray-500">Manage your personal information and settings</p>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
            <p class="font-bold">Success</p>
            <p><?php echo $message; ?></p>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
            <p class="font-bold">Error</p>
            <p><?php echo $error; ?></p>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="mb-4">
                <?php if ($user['profile_picture']): ?>
                    <img src="../<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-blue-100">
                <?php else: ?>
                    <div class="w-32 h-32 rounded-full mx-auto bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white text-4xl font-bold">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>
            <h3 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></h3>
            <p class="text-sm text-gray-500 mb-2">@<?php echo htmlspecialchars($user['username']); ?></p>
            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                <?php 
                echo match($user['role']) { 
                    'system_engineer' => 'bg-purple-100 text-purple-800',
                    'manager' => 'bg-yellow-100 text-yellow-800',
                    default => 'bg-blue-100 text-blue-800' 
                }; 
                ?>">
                <?php echo ucwords(str_replace('_', ' ', $user['role'])); ?>
            </span>
            
            <?php if ($user['is_super_admin']): ?>
                <div class="mt-3">
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                        🔒 Super Admin
                    </span>
                </div>
            <?php endif; ?>
            
            <div class="mt-6 border-t pt-4 text-left space-y-2 text-sm">
                <div class="flex items-center gap-2 text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Joined: <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                </div>
                <?php if ($user['last_login']): ?>
                <div class="flex items-center gap-2 text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Last login: <?php echo date('M d, Y H:i', strtotime($user['last_login'])); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-6">Edit Profile</h3>
            
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="John Doe">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="admin@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="+880 1XXX-XXXXXX">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username (Read-only)</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled class="w-full rounded-md border-gray-300 shadow-sm p-2.5 border bg-gray-100 text-gray-600">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profile Picture</label>
                    <input type="file" name="profile_picture" accept="image/*" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border">
                    <p class="text-xs text-gray-500 mt-1">Recommended: Square image, max 2MB (JPG, PNG, GIF)</p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bio / Description</label>
                    <textarea name="bio" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                </div>

                <hr class="my-6 border-gray-200">
                
                <h4 class="text-md font-semibold text-gray-700 mb-4">Change Password</h4>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password (leave blank to keep current)</label>
                    <input type="password" name="new_password" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="••••••••">
                    <p class="text-xs text-gray-500 mt-1">Minimum 6 characters recommended</p>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="dashboard.php" class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition font-semibold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
