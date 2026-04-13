<?php
session_start();
include("connect.php");
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// 1. LẤY THÔNG TIN ĐƠN HÀNG
$check = mysqli_query($link, "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id");
if (mysqli_num_rows($check) == 0) { header("Location: quanlydonhang.php"); exit(); }
$order = mysqli_fetch_assoc($check);

// 2. LẤY CHI TIẾT SẢN PHẨM
$details = mysqli_query($link, "SELECT od.*, p.name, p.image FROM order_details od JOIN products p ON od.product_id = p.id WHERE od.order_id = $order_id");

// 3. XỬ LÝ HỦY ĐƠN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_cancel'])) {
    $oid = (int)$_POST['cancel_order_id'];
    $pm = $order['payment_method']; 
    
    if ($pm == 'cod') {
        mysqli_query($link, "UPDATE orders SET status = 'Đã hủy' WHERE id = $oid");
        echo "<script>alert('Đã hủy đơn hàng thành công!'); window.location.href='quanlydonhang.php?status=Đã hủy';</script>";
    } else {
        $stk = mysqli_real_escape_string($link, $_POST['bank_info']);
        mysqli_query($link, "UPDATE orders SET status = 'Yêu cầu hủy', refund_info = '$stk' WHERE id = $oid");
        echo "<script>alert('Yêu cầu hủy đơn đã được gửi. Shop sẽ hoàn tiền cho bạn trong 24h!'); window.location.href='quanlydonhang.php?status=Yêu cầu hủy';</script>";
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 850px; margin: 40px auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.05); }
        .back-link { text-decoration: none; color: #007bff; font-size: 14px; display: inline-block; margin-bottom: 20px; }
        .order-header { text-align: center; margin-bottom: 30px; }
        .order-header h2 { margin: 0; font-size: 24px; color: #333; }
        .order-header p { color: #888; margin: 5px 0; }

        /* Khung thông tin giống ảnh bạn gửi */
        .info-box { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; }
        .info-item { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; font-size: 15px; color: #333; }
        .info-item strong { min-width: 100px; }

        .product-row { display: flex; align-items: center; gap: 20px; padding: 20px 0; border-bottom: 1px solid #eee; }
        .product-row img { width: 90px; height: 90px; object-fit: cover; border-radius: 8px; }
        .product-meta { flex: 1; }
        .product-price { font-weight: bold; color: #d10024; font-size: 18px; }

        .total-section { text-align: right; margin-top: 25px; font-size: 16px; }
        .total-amount { color: #d10024; font-size: 28px; font-weight: bold; margin-left: 10px; }

        /* Nút Hủy đơn */
        .cancel-action { margin-top: 40px; text-align: center; border-top: 1px solid #eee; padding-top: 30px; }
        .btn-cancel { background: #fff; color: #dc3545; border: 2px solid #dc3545; padding: 12px 35px; border-radius: 30px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-cancel:hover { background: #dc3545; color: #fff; }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); }
        .modal-content { background: #fff; margin: 10% auto; padding: 30px; border-radius: 15px; width: 450px; }
        .modal-content textarea { width: 100%; padding: 12px; margin: 15px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    </style>
</head>
<body>
<?php include("header.php"); ?>

<div class="detail-container">
    <a href="quanlydonhang.php" class="back-link">← Quay lại danh sách</a>

    <div class="order-header">
        <h2>Chi tiết đơn hàng #<?php echo $order['id']; ?></h2>
        <p>Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
    </div>

    <div class="info-box">
        <div class="info-item">👤 <strong>Người nhận:</strong> <?php echo htmlspecialchars($order['fullname']); ?></div>
        <div class="info-item">📞 <strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></div>
        <div class="info-item">📍 <strong>Địa chỉ giao:</strong> <?php echo htmlspecialchars($order['address']); ?></div>
        <div class="info-item">💳 <strong>Thanh toán:</strong> <span style="text-transform: uppercase; font-weight: bold; color: #555;"><?php echo $order['payment_method']; ?></span></div>
        <div class="info-item">🏷️ <strong>Trạng thái:</strong> <span style="color: #007bff; font-weight: bold;"><?php echo $order['status']; ?></span></div>
    </div>

    <?php while($d = mysqli_fetch_assoc($details)): ?>
        <div class="product-row">
            <img src="images/<?php echo $d['image']; ?>" alt="hoa">
            <div class="product-meta">
                <h4 style="margin: 0 0 5px 0; font-size: 17px;"><?php echo htmlspecialchars($d['name']); ?></h4>
                <div style="color: #777;">Số lượng: <?php echo $d['quantity']; ?></div>
            </div>
            <div class="product-price"><?php echo number_format($d['subtotal'], 0); ?>₫</div>
        </div>
    <?php endwhile; ?>

    <div class="total-section">
        Thành tiền: <span class="total-amount"><?php echo number_format($order['total'], 0); ?>₫</span>
    </div>

    <?php if($order['status'] == 'Chờ xác nhận' || $order['status'] == 'Chờ lấy hàng'): ?>
    <div class="cancel-action">
        <?php if($order['payment_method'] == 'cod'): ?>
            <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">
                <input type="hidden" name="cancel_order_id" value="<?php echo $order['id']; ?>">
                <button type="submit" name="confirm_cancel" class="btn-cancel">HỦY ĐƠN HÀNG</button>
            </form>
        <?php else: ?>
            <button type="button" class="btn-cancel" onclick="document.getElementById('refundModal').style.display='block'">HỦY ĐƠN & HOÀN TIỀN</button>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<div id="refundModal" class="modal">
    <div class="modal-content">
        <h3 style="color:#b10053; margin-top:0;">Yêu cầu hoàn tiền</h3>
        <p style="font-size: 14px; color: #666; line-height: 1.5;">Bạn đã thanh toán qua <b><?php echo strtoupper($order['payment_method']); ?></b>. Shop sẽ xử lý hoàn tiền trong 24h. Vui lòng nhập Số tài khoản và Tên ngân hàng nhận tiền:</p>
        <form method="POST">
            <input type="hidden" name="cancel_order_id" value="<?php echo $order['id']; ?>">
            <textarea name="bank_info" rows="4" placeholder="Ví dụ: Vietcombank - 12345678 - Tên: NGUYEN VAN A" required></textarea>
            <div style="display: flex; gap: 10px;">
                <button type="submit" name="confirm_cancel" style="flex: 1; padding: 12px; background: #d16b86; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">GỬI YÊU CẦU</button>
                <button type="button" onclick="document.getElementById('refundModal').style.display='none'" style="flex: 1; padding: 12px; background: #eee; border: none; border-radius: 8px; cursor: pointer;">ĐÓNG</button>
            </div>
        </form>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>