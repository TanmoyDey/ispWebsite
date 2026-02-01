<?php
require_once 'config.php';
require_once 'includes/nagad_api.php';

$payment_ref_id = $_GET['payment_ref_id'] ?? $_GET['paymentRefId'] ?? $_POST['payment_ref_id'] ?? $_POST['paymentRefId'] ?? '';

$redirect_base = 'payment.php';
$params = [];

if (empty($payment_ref_id)) {
    $params['nagad'] = 'invalid';
    header('Location: ' . $redirect_base . '?' . http_build_query($params));
    exit;
}

if (!empty($nagad_settings['is_active']) && !empty($nagad_settings['merchant_id'])) {
    $verify = nagad_verify_payment($nagad_settings, $payment_ref_id);
    if ($verify['success'] && !empty($verify['data'])) {
        $d = $verify['data'];
        $status = $d['status'] ?? $d['paymentStatus'] ?? '';
        $amount = $d['amount'] ?? 0;
        $invoice = $d['orderId'] ?? $d['merchantInvoiceNumber'] ?? '';
        if (stripos($status, 'completed') !== false || stripos($status, 'success') !== false) {
            try {
                $pdo->prepare("INSERT INTO nagad_transactions (payment_ref_id, merchant_invoice, amount, status, raw_response) VALUES (?, ?, ?, ?, ?)")
                    ->execute([$payment_ref_id, $invoice, $amount, 'Completed', json_encode($d)]);
            } catch (PDOException $e) {
                // table may not exist
            }
            $params['nagad'] = 'success';
            $params['trx'] = $payment_ref_id;
        } else {
            $params['nagad'] = 'failure';
        }
    } else {
        $params['nagad'] = 'verify_failed';
    }
} else {
    $params['nagad'] = 'invalid';
}

header('Location: ' . $redirect_base . '?' . http_build_query($params));
exit;
