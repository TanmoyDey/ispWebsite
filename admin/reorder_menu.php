<?php
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo "Unauthorized";
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['order']) && is_array($input['order'])) {
    try {
        $pdo->beginTransaction();
        
        // Prepare statement
        $stmt = $pdo->prepare("UPDATE menu_items SET display_order = ? WHERE id = ?");
        
        // Loop through order array (index is the new order, value is the ID)
        foreach ($input['order'] as $position => $id) {
            // position is 0-indexed, so add 1
            $stmt->execute([$position + 1, $id]);
        }
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Order updated']);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
}
?>
