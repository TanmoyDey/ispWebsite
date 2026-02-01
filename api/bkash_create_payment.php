<?php
header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/bkash_api.php';

if (empty($bkash_settings['is_active']) || empty($bkash_settings['app_key'])) {
    echo json_encode(['success' => false, 'error' => 'bKash is not enabled or not configured.']);
    exit;
}

$amount = isset($_POST['amount']) ? preg_replace('/[^0-9.]/', '', $_POST['amount']) : (isset($_GET['amount']) ? preg_replace('/[^0-9.]/', '', $_GET['amount']) : '');
$invoice = isset($_POST['invoice']) ? trim($_POST['invoice']) : (isset($_GET['invoice']) ? trim($_GET['invoice']) : '');
$payer_ref = isset($_POST['payer_ref']) ? trim($_POST['payer_ref']) : (isset($_GET['payer_ref']) ? trim($_GET['payer_ref']) : '');

if ($amount === '' || (float) $amount <= 0) {
    echo json_encode(['success' => false, 'error' => 'Valid amount required.']);
    exit;
}
if ($invoice === '') {
    $invoice = 'INV' . date('YmdHis') . rand(100, 999);
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base = $protocol . '://' . $host . dirname(dirname($_SERVER['SCRIPT_NAME']));
$callback_url = rtrim($base, '/') . '/bkash_callback.php';

$token_result = bkash_get_token($bkash_settings);
if (!$token_result['success']) {
    echo json_encode(['success' => false, 'error' => $token_result['error'] ?? 'Token failed']);
    exit;
}

$create_result = bkash_create_payment($bkash_settings, $token_result['id_token'], $amount, $invoice, $callback_url, $payer_ref);
if (!$create_result['success']) {
    echo json_encode(['success' => false, 'error' => $create_result['error'] ?? 'Create payment failed']);
    exit;
}

echo json_encode([
    'success' => true,
    'bkashURL' => $create_result['bkashURL'],
    'paymentID' => $create_result['paymentID'],
    'invoice' => $invoice
]);
