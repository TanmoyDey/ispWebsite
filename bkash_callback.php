<?php
require_once 'config.php';
require_once 'includes/bkash_api.php';

$payment_id = $_GET['paymentID'] ?? '';
$status = $_GET['status'] ?? '';
$signature = $_GET['signature'] ?? '';

$redirect_base = 'payment.php';
$params = [];

if (empty($payment_id) || empty($status)) {
    $params['bkash'] = 'invalid';
    header('Location: ' . $redirect_base . '?' . http_build_query($params));
    exit;
}

if ($status === 'success' && !empty($bkash_settings['is_active']) && !empty($bkash_settings['app_key'])) {
    $token_result = bkash_get_token($bkash_settings);
    if ($token_result['success']) {
        $exec = bkash_execute_payment($bkash_settings, $token_result['id_token'], $payment_id);
        if ($exec['success'] && ($exec['transactionStatus'] ?? '') === 'Completed') {
            try {
                $pdo->prepare("INSERT INTO bkash_transactions (payment_id, trx_id, merchant_invoice, amount, status, customer_msisdn, raw_response) VALUES (?, ?, ?, ?, ?, ?, ?)")
                    ->execute([
                        $payment_id,
                        $exec['trxID'] ?? '',
                        $exec['data']['merchantInvoiceNumber'] ?? '',
                        $exec['amount'] ?? 0,
                        'Completed',
                        $exec['data']['customerMsisdn'] ?? null,
                        json_encode($exec['data'])
                    ]);
            } catch (PDOException $e) {
                // table may not exist
            }
            $params['bkash'] = 'success';
            $params['trx'] = $exec['trxID'] ?? '';
        } else {
            $params['bkash'] = 'execute_failed';
        }
    } else {
        $params['bkash'] = 'token_failed';
    }
} elseif ($status === 'failure' || $status === 'cancel') {
    $params['bkash'] = $status === 'cancel' ? 'cancelled' : 'failure';
} else {
    $params['bkash'] = 'invalid';
}

header('Location: ' . $redirect_base . '?' . http_build_query($params));
exit;
