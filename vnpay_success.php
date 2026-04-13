<?php
/**
 * vnpay_success.php
 * Trang chạy trên localhost — xóa session giỏ hàng và hiện kết quả
 */
session_start();

$status   = $_GET['status']        ?? 'fail';
$orderId  = (int)($_GET['order_id'] ?? 0);
$transNo  = $_GET['trans_no']      ?? '';
$amount   = (int)($_GET['amount']  ?? 0);
$respCode = $_GET['response_code'] ?? '';

// Xóa giỏ hàng bên localhost
if ($status === 'success') {
    unset($_SESSION['cart']);
    unset($_SESSION['vnpay_order_id']);
}

$errorMessages = [
    '07' => 'Giao dịch bị nghi ngờ gian lận',
    '09' => 'Thẻ chưa đăng ký Internet Banking',
    '10' => 'Xác thực thẻ sai quá 3 lần',
    '11' => 'Hết hạn chờ thanh toán',
    '12' => 'Thẻ bị khóa',
    '13' => 'Sai mật khẩu OTP',
    '24' => 'Khách hàng hủy giao dịch',
    '51' => 'Tài khoản không đủ số dư',
    '65' => 'Vượt hạn mức giao dịch trong ngày',
    '75' => 'Ngân hàng đang bảo trì',
    '79' => 'Nhập sai mật khẩu quá số lần cho phép',
    '99' => 'Lỗi không xác định',
];
$errMsg = $errorMessages[$respCode] ?? 'Thanh toán không thành công (mã ' . $respCode . ')';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Kết quả thanh toán | Daisy Flower</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .result-card {
      max-width: 580px; margin: 50px auto;
      background: #fff; border-radius: 16px;
      box-shadow: 0 4px 24px rgba(0,0,0,.08);
      padding: 40px 36px; text-align: center;
    }
    .result-icon { font-size: 72px; margin-bottom: 16px; }
    .result-card h2 { margin: 0 0 10px; font-size: 26px; }
    .detail-table { width:100%; border-collapse:collapse; margin:24px 0; text-align:left; }
    .detail-table td { padding:10px 12px; border-bottom:1px solid #f0e0e8; font-size:14px; }
    .detail-table td:first-child { color:#888; width:45%; }
    .detail-table td:last-child  { font-weight:600; color:#333; }
    .btn-group { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-top:24px; }
    .btn-primary { padding:11px 28px; background:#d16b86; color:#fff; border-radius:30px; text-decoration:none; font-weight:600; font-size:15px; }
    .btn-primary:hover { background:#ba4f70; }
    .btn-secondary { padding:11px 28px; background:#f5f5f5; color:#333; border-radius:30px; text-decoration:none; font-weight:600; font-size:15px; border:1px solid #ddd; }
    .badge-success { background:#e6f9f0; color:#1a8a50; padding:5px 16px; border-radius:20px; font-size:13px; display:inline-block; margin-top:6px; }
    .badge-fail    { background:#fdecea; color:#c62828; padding:5px 16px; border-radius:20px; font-size:13px; display:inline-block; margin-top:6px; }
  </style>
</head>
<body>
<?php include("header.php"); ?>

<div class="result-card">
  <?php if ($status === 'success'): ?>
    <div class="result-icon">🎉</div>
    <h2 style="color:#1a8a50;">Thanh toán thành công!</h2>
    <p style="color:#555;">Cảm ơn bạn đã đặt hàng tại <strong>Daisy Flower</strong> 🌸</p>
    <span class="badge-success">✔ VNPay xác nhận thành công</span>
    <table class="detail-table">
      <tr><td>Mã đơn hàng</td>          <td>#<?php echo $orderId; ?></td></tr>
      <tr><td>Mã giao dịch VNPay</td>   <td><?php echo htmlspecialchars($transNo); ?></td></tr>
      <tr><td>Số tiền đã thanh toán</td><td style="color:#d16b86;"><?php echo number_format($amount,0); ?>₫</td></tr>
      <tr><td>Phương thức</td>           <td>VNPay</td></tr>
      <tr><td>Trạng thái</td>            <td style="color:#1a8a50;">Chờ duyệt ✓</td></tr>
    </table>
    <p style="font-size:13px;color:#999;">Chúng tôi sẽ xử lý và giao hàng sớm nhất.</p>
    <div class="btn-group">
      <a href="quanlydonhang.php" class="btn-primary">Xem đơn hàng</a>
      <a href="index.php" class="btn-secondary">Tiếp tục mua sắm</a>
    </div>

  <?php else: ?>
    <div class="result-icon">❌</div>
    <h2 style="color:#c62828;">Thanh toán không thành công</h2>
    <span class="badge-fail"><?php echo htmlspecialchars($errMsg); ?></span>
    <table class="detail-table">
      <tr><td>Mã đơn hàng</td><td>#<?php echo $orderId; ?></td></tr>
      <tr><td>Trạng thái</td> <td style="color:#c62828;">Đã hủy</td></tr>
    </table>
    <p style="font-size:13px;color:#999;margin-top:8px;">Bạn có thể thêm lại sản phẩm và thử thanh toán lại.</p>
    <div class="btn-group">
      <a href="cart.php" class="btn-primary">Quay lại giỏ hàng</a>
      <a href="index.php" class="btn-secondary">Trang chủ</a>
    </div>
  <?php endif; ?>
</div>

<?php include("footer.php"); ?>
</body>
</html>