<?php
require_once 'config.php';

// Check current menu items
$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY display_order");
$menus = $stmt->fetchAll();

echo "Current Menu Items:\n";
echo "==================\n";
foreach ($menus as $m) {
    echo $m['title'] . " -> " . $m['link'] . "\n";
}

echo "\n\nUpdating 'প্যাকেজসমূহ' to link to 'package.php'...\n";

// Update the menu item
$update = $pdo->prepare("UPDATE menu_items SET link = 'package.php' WHERE title = 'প্যাকেজসমূহ'");
$update->execute();

echo "✅ Updated successfully!\n\n";

// Show updated menu
$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY display_order");
$menus = $stmt->fetchAll();

echo "Updated Menu Items:\n";
echo "==================\n";
foreach ($menus as $m) {
    echo $m['title'] . " -> " . $m['link'] . "\n";
}
?>
