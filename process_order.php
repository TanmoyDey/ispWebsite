<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}
if (!csrf_verify()) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token. Please refresh and try again.']);
    exit;
}

// Get POST data
$package_name = $_POST['package_name'] ?? '';
$package_price = $_POST['package_price'] ?? '';
$customer_name = $_POST['name'] ?? '';
$customer_phone = $_POST['phone'] ?? '';
$customer_address = $_POST['address'] ?? '';
$location = $_POST['location'] ?? '';

// Basic validation
if (empty($package_name) || empty($customer_name) || empty($customer_phone)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO package_orders (package_name, package_price, customer_name, customer_phone, customer_address, location) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$package_name, $package_price, $customer_name, $customer_phone, $customer_address, $location]);
    
    echo json_encode(['success' => true, 'message' => 'Order submitted successfully! We will contact you soon.']);
} catch (PDOException $e) {
    // Log error for admin, show generic message to user
    // error_log($e->getMessage()); 
    echo json_encode(['success' => false, 'message' => 'Database error occurred. Please try again later.']);
}
?>
