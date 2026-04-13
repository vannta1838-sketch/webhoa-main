<?php
/**
 * vnpay_ipn.php
 * VNPay gọi URL này server-to-server để xác nhận giao dịch
 * Không hiển thị cho người dùng — chỉ trả JSON cho VNPay
 */
include("connect.php");
include("vnpay_config.php");

// Xác thực chữ ký — dùng hàm vnpay_verify() chuẩn
$vnpData     = $_GET;
$signatureOk = vnpay_verify($vnpData);

if (!$signatureOk) {
    echo json_encode(['RspCode' => '97', 'Message' => 'Invalid signature']);
    exit;
}

$responseCode = $vnpData['vnp_ResponseCode']  ?? '';
$txnRef       = $vnpData['vnp_TxnRef']        ?? '';
$transNo      = $vnpData['vnp_TransactionNo'] ?? '';
$amountPaid   = isset($vnpData['vnp_Amount']) ? (int)($vnpData['vnp_Amount'] / 100) : 0;
$orderId      = (int)explode('_', $txnRef)[0];

if ($orderId <= 0) {
    echo json_encode(['RspCode' => '01', 'Message' => 'Order not found']);
    exit;
}

// Lấy đơn hàng
$res   = mysqli_query($link, "SELECT * FROM orders WHERE id = $orderId");
$order = mysqli_fetch_assoc($res);

if (!$order) {
    echo json_encode(['RspCode' => '01', 'Message' => 'Order not found']);
    exit;
}

// Kiểm tra số tiền
if ($amountPaid !== (int)$order['total']) {
    echo json_encode(['RspCode' => '04', 'Message' => 'Invalid amount']);
    exit;
}

// Tránh xử lý 2 lần
if ($order['status'] !== 'Chờ thanh toán') {
    echo json_encode(['RspCode' => '02', 'Message' => 'Order already confirmed']);
    exit;
}

// Cập nhật trạng thái
if ($responseCode === '00') {
    $tn = mysqli_real_escape_string($link, $transNo);
    mysqli_query($link,
        "UPDATE orders
         SET status = 'Chờ duyệt', payment_status = 'paid', vnpay_txn = '$tn'
         WHERE id = $orderId"
    );
} else {
    mysqli_query($link,
        "UPDATE orders SET status = 'Đã hủy', payment_status = 'failed'
         WHERE id = $orderId"
    );
}

// Luôn trả 00 để VNPay biết đã nhận
echo json_encode(['RspCode' => '00', 'Message' => 'Confirm success']);
exit;