<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

define('VNP_TMN_CODE',    '8SKOW9B1');
define('VNP_HASH_SECRET', '9FBKH6JZ17L9H0GFZFJRTL64JAHRNNXA');
define('VNP_URL',         'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
define('VNP_RETURN_URL',  'http://127.0.0.1/webhoa/vnpay_return.php');
define('VNP_IPN_URL',     'http://127.0.0.1/webhoa/vnpay_ipn.php');

function buildVnpayUrl(int $orderId, int $amount, string $orderInfo, string $clientIp): string
{
    $vnp_Params = [];
    $vnp_Params['vnp_Version']    = '2.1.0';
    $vnp_Params['vnp_Command']    = 'pay';
    $vnp_Params['vnp_TmnCode']    = VNP_TMN_CODE;
    $vnp_Params['vnp_Amount']     = $amount * 100;
    $vnp_Params['vnp_CurrCode']   = 'VND';
    $vnp_Params['vnp_TxnRef']     = $orderId . '_' . time();
    $vnp_Params['vnp_OrderInfo']  = $orderInfo;
    $vnp_Params['vnp_OrderType']  = 'other';
    $vnp_Params['vnp_Locale']     = 'vn';
    $vnp_Params['vnp_ReturnUrl']  = VNP_RETURN_URL;
    $vnp_Params['vnp_IpAddr']     = $clientIp;
    $vnp_Params['vnp_CreateDate'] = date('YmdHis');
    $vnp_Params['vnp_ExpireDate'] = date('YmdHis', strtotime('+15 minutes'));

    ksort($vnp_Params);
    $query = ''; $hashdata = ''; $i = 0;
    foreach ($vnp_Params as $key => $value) {
        if ($i == 1) {
            $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
            $query    .= '&' . urlencode($key) . '=' . urlencode($value);
        } else {
            $hashdata .= urlencode($key) . '=' . urlencode($value);
            $query    .= urlencode($key) . '=' . urlencode($value);
            $i = 1;
        }
    }
    $vnp_SecureHash = hash_hmac('sha512', $hashdata, VNP_HASH_SECRET);
    return VNP_URL . '?' . $query . '&vnp_SecureHash=' . $vnp_SecureHash;
}

function vnpay_verify(array $vnpData): bool
{
    if (!isset($vnpData['vnp_SecureHash'])) return false;

    $receivedHash = $vnpData['vnp_SecureHash'];
    unset($vnpData['vnp_SecureHash']);
    unset($vnpData['vnp_SecureHashType']);

    ksort($vnpData);
    $hashdata = ''; $i = 0;
    foreach ($vnpData as $key => $value) {
        if ($i == 1) {
            $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
        } else {
            $hashdata .= urlencode($key) . '=' . urlencode($value);
            $i = 1;
        }
    }
    $secureHash = hash_hmac('sha512', $hashdata, VNP_HASH_SECRET);
    return hash_equals($secureHash, strtolower($receivedHash));
}