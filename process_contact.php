<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!csrf_verify()) {
        header("Location: index.php?msg=csrf#contact");
        exit;
    }
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);
    
    if ($phone && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (phone, message, is_read) VALUES (?, ?, 0)");
        if ($stmt->execute([$phone, $message])) {
            // Redirect back with success message
            header("Location: index.php?msg=success#contact");
            exit();
        } else {
            header("Location: index.php?msg=error#contact");
            exit();
        }
    } else {
        header("Location: index.php?msg=error#contact");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
