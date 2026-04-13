<?php
session_start();
include("connect.php");
include("vnpay_config.php");

$vnpData     = $_GET;
$signatureOk = vnpay_verify($vnpData);

$responseCode = $vnpData['vnp_ResponseCode'] ?? '';
$txnRef       = $vnpData['vnp_TxnRef']       ?? '';
$transNo      = $vnpData['vnp_TransactionNo'] ?? '';
$amountPaid   = isset($vnpData['vnp_Amount']) ? (int)($vnpData['vnp_Amount'] / 100) : 0;
$orderId      = (int)explode('_', $txnRef)[0];

$paymentSuccess = false;

if ($signatureOk && $orderId > 0) {
    $res = mysqli_query($link, "SELECT * FROM orders WHERE id = $orderId");
    if ($order = mysqli_fetch_assoc($res)) {
        if ($responseCode === '00' && $order['status'] === 'Chờ thanh toán') {
            $tn = mysqli_real_escape_string($link, $transNo);
            mysqli_query($link,
                "UPDATE orders SET status='Chờ duyệt', payment_status='paid', vnpay_txn='$tn'
                 WHERE id=$orderId"
            );
            $paymentSuccess = true;
        } elseif ($order['status'] === 'Chờ duyệt') {
            $paymentSuccess = true;
        } elseif ($responseCode !== '00') {
            mysqli_query($link,
                "UPDATE orders SET status='Đã hủy', payment_status='failed' WHERE id=$orderId"
            );
        }
    }
}

// Xóa giỏ hàng
if ($paymentSuccess) {
    unset($_SESSION['cart']);
    unset($_SESSION['vnpay_order_id']);

    // Redirect về localhost để xóa session bên localhost luôn
    // Truyền orderId, transNo, amount qua URL để hiện trang thành công
    $params = http_build_query([
        'order_id'  => $orderId,
        'trans_no'  => $transNo,
        'amount'    => $amountPaid,
        'status'    => 'success'
    ]);
    header('Location: http://localhost/webhoa/vnpay_success.php?' . $params);
    exit();
}

// Nếu thất bại → redirect về localhost hiện trang thất bại
if (!$paymentSuccess) {
    $params = http_build_query([
        'order_id'     => $orderId,
        'response_code'=> $responseCode,
        'status'       => 'fail'
    ]);
    header('Location: http://localhost/webhoa/vnpay_success.php?' . $params);
    exit();
}