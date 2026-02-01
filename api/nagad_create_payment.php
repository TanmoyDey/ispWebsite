<?php
header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/nagad_api.php';

if (empty($nagad_settings['is_active']) || empty($nagad_settings['merchant_id'])) {
    echo json_encode(['success' => false, 'error' => 'Nagad is not enabled or not configured.']);
    exit;
}

$amount = isset($_POST['amount']) ? preg_replace('/[^0-9.]/', '', $_POST['amount']) : (isset($_GET['amount']) ? preg_replace('/[^0-9.]/', '', $_GET['amount']) : '');
$invoice = isset($_POST['invoice']) ? trim($_POST['invoice']) : (isset($_GET['invoice']) ? trim($_GET['invoice']) : '');

if ($amount === '' || (float) $amount <= 0) {
    echo json_encode(['success' => false, 'error' => 'Valid amount required.']);
    exit;
}
if ($invoice === '') {
    $invoice = 'NAG' . date('YmdHis') . rand(100, 999);
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base = $protocol . '://' . $host . dirname(dirname($_SERVER['SCRIPT_NAME']));
$callback_url = rtrim($base, '/') . '/nagad_callback.php';

$result = nagad_create_payment($nagad_settings, $amount, $invoice, $callback_url);
if (!$result['success']) {
    echo json_encode(['success' => false, 'error' => $result['error'] ?? 'Create payment failed']);
    exit;
}

echo json_encode([
    'success' => true,
    'callBackUrl' => $result['callBackUrl'],
    'paymentRefId' => $result['paymentRefId'] ?? '',
    'invoice' => $invoice
]);
