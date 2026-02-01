<?php
/**
 * Nagad Payment Gateway API helper
 * Init -> Complete -> redirect to callBackUrl; Verify on callback
 * Requires: merchant_id, merchant_number, public_key (Nagad), private_key (merchant) - PEM format
 */
if (!defined('NAGAD_LOADED')) {
    define('NAGAD_LOADED', true);
}

function nagad_get_base_url($settings) {
    $url = trim($settings['base_url'] ?? '');
    if ($url !== '') {
        return rtrim($url, '/');
    }
    return $settings['is_sandbox'] ? 'http://sandbox.mynagad.com:10080/remote-payment-gateway-1.0/api' : 'https://api.mynagad.com/api';
}

function nagad_encrypt_public($plain, $publicKeyPem) {
    $key = openssl_pkey_get_public($publicKeyPem);
    if (!$key) return null;
    $encrypted = '';
    $ok = openssl_public_encrypt($plain, $encrypted, $key, OPENSSL_PKCS1_PADDING);
    openssl_pkey_free($key);
    return $ok ? base64_encode($encrypted) : null;
}

function nagad_decrypt_private($encryptedB64, $privateKeyPem) {
    $key = openssl_pkey_get_private($privateKeyPem);
    if (!$key) return null;
    $decrypted = '';
    $ok = openssl_private_decrypt(base64_decode($encryptedB64), $decrypted, $key, OPENSSL_PKCS1_PADDING);
    openssl_pkey_free($key);
    return $ok ? $decrypted : null;
}

function nagad_sign($data, $privateKeyPem) {
    $key = openssl_pkey_get_private($privateKeyPem);
    if (!$key) return null;
    $sig = '';
    openssl_sign($data, $sig, $key, OPENSSL_ALGO_SHA256);
    openssl_pkey_free($key);
    return base64_encode($sig);
}

function nagad_create_payment($settings, $amount, $invoice, $callback_url) {
    if (empty($settings['merchant_id']) || empty($settings['merchant_number']) || empty($settings['public_key']) || empty($settings['private_key'])) {
        return ['success' => false, 'error' => 'Nagad credentials not configured'];
    }
    $base = nagad_get_base_url($settings);
    $merchant_id = $settings['merchant_id'];
    $merchant_number = $settings['merchant_number'];
    $public_key = $settings['public_key'];
    $private_key = $settings['private_key'];

    // Step 1: Initialize
    $init_url = $base . '/check-out/initialize/' . $merchant_id . '/' . $invoice;
    $sensitive_init = json_encode(['merchantCallbackURL' => $callback_url]);
    $enc_sensitive = nagad_encrypt_public($sensitive_init, $public_key);
    $signature = nagad_sign($sensitive_init, $private_key);
    if (!$enc_sensitive || !$signature) {
        return ['success' => false, 'error' => 'RSA encrypt/sign failed. Check public/private key format (PEM).'];
    }
    $date_time = date('YmdHis');
    $init_body = [
        'accountNumber' => $merchant_number,
        'dateTime' => $date_time,
        'sensitiveData' => $enc_sensitive,
        'signature' => $signature
    ];
    $ch = curl_init($init_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($init_body));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $init_data = json_decode($res, true);
    if ($code !== 200 || empty($init_data['sensitiveData']) || empty($init_data['signature'])) {
        return ['success' => false, 'error' => $init_data['message'] ?? $init_data['reason'] ?? 'Init failed', 'raw' => $res];
    }

    $dec_init = nagad_decrypt_private($init_data['sensitiveData'], $private_key);
    if (!$dec_init) {
        return ['success' => false, 'error' => 'Decrypt init response failed.'];
    }
    $dec_obj = json_decode($dec_init, true);
    $payment_ref_id = $dec_obj['paymentReferenceId'] ?? '';
    $challenge = $dec_obj['challenge'] ?? '';
    if ($payment_ref_id === '' || $challenge === '') {
        return ['success' => false, 'error' => 'Invalid init response.'];
    }

    // Step 2: Complete
    $complete_url = $base . '/check-out/complete/' . $payment_ref_id;
    $order_data = [
        'merchantId' => $merchant_id,
        'orderId' => $invoice,
        'currencyCode' => '050',
        'amount' => (string) $amount,
        'challenge' => $challenge
    ];
    $order_json = json_encode($order_data);
    $enc_order = nagad_encrypt_public($order_json, $public_key);
    $sig_order = nagad_sign($order_json, $private_key);
    if (!$enc_order || !$sig_order) {
        return ['success' => false, 'error' => 'RSA encrypt/sign complete failed.'];
    }
    $complete_body = [
        'sensitiveData' => $enc_order,
        'signature' => $sig_order,
        'merchantCallbackURL' => $callback_url
    ];
    $ch = curl_init($complete_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($complete_body));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $complete_data = json_decode($res, true);
    if ($code !== 200 || empty($complete_data['callBackUrl'])) {
        return ['success' => false, 'error' => $complete_data['message'] ?? $complete_data['reason'] ?? 'Complete failed', 'raw' => $res];
    }
    if (isset($complete_data['status']) && strtoupper($complete_data['status']) !== 'SUCCESS') {
        return ['success' => false, 'error' => $complete_data['message'] ?? 'Payment not successful.', 'raw' => $res];
    }
    return ['success' => true, 'callBackUrl' => $complete_data['callBackUrl'], 'paymentRefId' => $payment_ref_id];
}

function nagad_verify_payment($settings, $payment_ref_id) {
    $base = nagad_get_base_url($settings);
    $url = $base . '/verify/payment/' . $payment_ref_id;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode($res, true);
    if ($code !== 200) {
        return ['success' => false, 'error' => $data['message'] ?? 'Verify failed', 'raw' => $res];
    }
    return ['success' => true, 'data' => $data];
}
