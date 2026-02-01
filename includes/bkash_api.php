<?php
/**
 * bKash Payment Gateway API helper
 * Grant Token, Create Payment, Execute Payment
 * Docs: https://developer.bka.sh/
 */
if (!defined('BKASH_LOADED')) {
    define('BKASH_LOADED', true);
}

function bkash_get_token($settings) {
    if (empty($settings['app_key']) || empty($settings['app_secret']) || empty($settings['username']) || empty($settings['password']) || empty($settings['base_url'])) {
        return ['success' => false, 'error' => 'bKash credentials not configured'];
    }
    $base = rtrim($settings['base_url'], '/');
    $url = $base . '/checkout/token/grant';
    $payload = json_encode(['app_key' => $settings['app_key'], 'app_secret' => $settings['app_secret']]);
    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'username: ' . $settings['username'],
        'password: ' . $settings['password']
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode($res, true);
    if ($code === 200 && !empty($data['id_token'])) {
        return ['success' => true, 'id_token' => $data['id_token']];
    }
    return ['success' => false, 'error' => $data['errorMessage'] ?? $data['statusMessage'] ?? 'Token failed', 'raw' => $res];
}

function bkash_create_payment($settings, $id_token, $amount, $invoice_number, $callback_url, $payer_reference = '') {
    $base = rtrim($settings['base_url'], '/');
    $url = $base . '/tokenized/checkout/payment/create';
    $body = [
        'mode' => '0011',
        'amount' => (string) $amount,
        'currency' => 'BDT',
        'intent' => 'authorization',
        'merchantInvoiceNumber' => $invoice_number,
        'callbackURL' => $callback_url
    ];
    if ($payer_reference !== '') {
        $body['payerReference'] = preg_replace('/[<>"&]/', '', $payer_reference);
    }
    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: ' . $id_token,
        'X-App-Key: ' . $settings['app_key']
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode($res, true);
    if ($code === 200 && !empty($data['paymentID']) && !empty($data['bkashURL'])) {
        return ['success' => true, 'paymentID' => $data['paymentID'], 'bkashURL' => $data['bkashURL'], 'transactionStatus' => $data['transactionStatus'] ?? ''];
    }
    return ['success' => false, 'error' => $data['errorMessage'] ?? $data['statusMessage'] ?? 'Create payment failed', 'raw' => $res];
}

function bkash_execute_payment($settings, $id_token, $payment_id) {
    $base = rtrim($settings['base_url'], '/');
    $url = $base . '/tokenized/checkout/execute/' . $payment_id;
    $headers = [
        'Accept: application/json',
        'Authorization: ' . $id_token,
        'X-App-Key: ' . $settings['app_key']
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode($res, true);
    if ($code === 200 && !empty($data['transactionStatus'])) {
        return ['success' => true, 'transactionStatus' => $data['transactionStatus'], 'trxID' => $data['trxID'] ?? '', 'amount' => $data['amount'] ?? '', 'data' => $data];
    }
    return ['success' => false, 'error' => $data['errorMessage'] ?? $data['statusMessage'] ?? 'Execute failed', 'raw' => $res];
}
