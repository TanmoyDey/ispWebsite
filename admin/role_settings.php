<?php
require_once '../config.php';

// Refresh role from DB to ensure latest permissions
if (isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT role FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $user_role = $stmt->fetchColumn();
    if ($user_role) {
        $_SESSION['role'] = $user_role;
    }
}

// Temporarily allow all logged-in users (REMOVE THIS LATER!)
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Reset all permissions first (to handle unchecked boxes)
    // Actually, safer to iterate through POST keys or potential sections
    // Let's use ON DUPLICATE KEY UPDATE
    
    $roles = ['admin', 'manager'];
    $sections = ['dashboard', 'hero', 'packages', 'services', 'features', 'coverage', 'pages', 'menu', 'messages', 'settings', 'users', 'roles'];
    
    foreach ($roles as $role) {
        foreach ($sections as $section) {
            $key = "perm_{$role}_{$section}";
            $can_access = isset($_POST[$key]) ? 1 : 0;
            
            // Upsert permission
            $sql = "INSERT INTO role_permissions (role, section, can_access) VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE can_access = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$role, $section, $can_access, $can_access]);
        }
    }
    
    $message = "Permissions updated successfully!";
}

// Fetch current permissions
$stmt = $pdo->query("SELECT * FROM role_permissions");
$permissions = $stmt->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_UNIQUE|PDO::FETCH_ASSOC); 
// Group by composite key? No, fetchAll logic is tricky with multiple columns.
// Let's fetch plain and map in PHP.
$stmt = $pdo->query("SELECT * FROM role_permissions");
$raw_perms = $stmt->fetchAll();
$perms_map = [];
foreach ($raw_perms as $p) {
    $perms_map[$p['role']][$p['section']] = $p['can_access'];
}

$sections_display = [
    'dashboard' => 'Dashboard',
    'hero' => 'Hero Slides',
    'packages' => 'Packages',
    'services' => 'Services',
    'features' => 'Features',
    'coverage' => 'Coverage Area',
    'pages' => 'Page Manager',
    'menu' => 'Menu Manager',
    'messages' => 'Messages',
    'settings' => 'Site Settings',
    'users' => 'User Manager',
    'roles' => 'Role Settings'
];

require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Role Permissions</h2>
    <p class="text-sm text-gray-500">Manage what each role can access. System Engineers have full access.</p>
</div>

<?php if ($message): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
        <p class="font-bold">Success</p>
        <p><?php echo $message; ?></p>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="p-6">
        <form action="" method="POST">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Admin</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($sections_display as $sec_key => $sec_name): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo $sec_name; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="perm_admin_<?php echo $sec_key; ?>" value="1" 
                                        class="form-checkbox h-5 w-5 text-blue-600 rounded focus:ring-blue-500"
                                        <?php echo ($perms_map['admin'][$sec_key] ?? 0) ? 'checked' : ''; ?>>
                                </label>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="perm_manager_<?php echo $sec_key; ?>" value="1" 
                                        class="form-checkbox h-5 w-5 text-blue-600 rounded focus:ring-blue-500"
                                        <?php echo ($perms_map['manager'][$sec_key] ?? 0) ? 'checked' : ''; ?>>
                                </label>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-md transition">
                    Save Permissions
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
