<?php
session_start();
include("connect.php");

// =========================================================================
// 1. TỰ ĐỘNG THIẾT LẬP CSDL (Sửa lỗi Font để Admin cập nhật được trạng thái)
// =========================================================================
// Câu lệnh này cực kỳ quan trọng: Nó ép cột status về chuẩn tiếng Việt (utf8mb4) 
// để khi Admin bấm "Lưu", CSDL có thể so sánh đúng chữ "Chờ xác nhận".
mysqli_query($link, "ALTER TABLE orders MODIFY COLUMN status VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chờ xác nhận'");

$checkPayment = mysqli_query($link, "SHOW COLUMNS FROM orders LIKE 'payment_method'");
if (mysqli_num_rows($checkPayment) == 0) {
    mysqli_query($link, "ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cod'");
}

$checkRefund = mysqli_query($link, "SHOW COLUMNS FROM orders LIKE 'refund_info'");
if (mysqli_num_rows($checkRefund) == 0) {
    mysqli_query($link, "ALTER TABLE orders ADD COLUMN refund_info TEXT DEFAULT NULL");
}

// 2. LẤY DỮ LIỆU GIỎ HÀNG
if (isset($_GET['type']) && $_GET['type'] == 'buy_now') {
    $cartData = $_SESSION['buy_now'] ?? [];
} else {
    if (isset($_POST['process_checkout']) && isset($_POST['selected_items'])) {
        $_SESSION['selected_items'] = $_POST['selected_items'];
    }
    $cartData = [];
    if (isset($_SESSION['cart']) && isset($_SESSION['selected_items'])) {
        foreach ($_SESSION['selected_items'] as $selected_id) {
            $cartData[$selected_id] = $_SESSION['cart'][$selected_id];
        }
    } else {
        $cartData = $_SESSION['cart'] ?? []; 
    }
}

$error = '';
$show_qr_page = false; 

// 3. XỬ LÝ ĐẶT HÀNG
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fullname'])) {
    $fullname = mysqli_real_escape_string($link, trim($_POST['fullname']));
    $phone = mysqli_real_escape_string($link, trim($_POST['phone']));
    $address = mysqli_real_escape_string($link, trim($_POST['address']));
    $payment_method = mysqli_real_escape_string($link, $_POST['payment_method'] ?? 'cod');
    $created_at = date('Y-m-d H:i:s');
    
    $user_id = $_SESSION['user_id'] ?? null;
    $uid_sql = 'NULL';
    if ($user_id) {
        $check_user_exist = mysqli_query($link, "SELECT id FROM users WHERE id = $user_id");
        if (mysqli_num_rows($check_user_exist) > 0) {
            $uid_sql = (int)$user_id;
        }
    }

    if ($fullname === '' || $phone === '' || $address === '') {
        $error = 'Vui lòng điền đầy đủ thông tin!';
    } elseif (!$cartData || count($cartData) === 0) {
        $error = 'Giỏ hàng trống!';
    } else {
        $total = 0;
        foreach ($cartData as $pid => $qty){
            $res = mysqli_query($link, "SELECT price, flash_sale_discount FROM products WHERE id = ".(int)$pid);
            if ($row = mysqli_fetch_assoc($res)) {
                $giaGoc = $row['price'];
                $giamGia = $row['flash_sale_discount'];
                // Tính giá đã trừ Flash Sale
                $giaBan = $giaGoc - ($giaGoc * $giamGia / 100);
                $total += $giaBan * (int)$qty; 
            }
        }

        $init_status = 'Chờ xác nhận';
        $sql_order = "INSERT INTO orders (fullname, phone, address, total, created_at, user_id, status, payment_method)
                      VALUES ('$fullname','$phone','$address',$total,'$created_at',$uid_sql,'$init_status','$payment_method')";

        if (mysqli_query($link, $sql_order)) {
            $order_id = mysqli_insert_id($link);

            foreach ($cartData as $pid => $qty) {
                $res = mysqli_query($link, "SELECT price FROM products WHERE id=".(int)$pid);
                if ($row = mysqli_fetch_assoc($res)) {
                    $subtotal = $row['price'] * $qty;
                    mysqli_query($link, "INSERT INTO order_details (order_id, product_id, quantity, price, subtotal) 
                                         VALUES ($order_id, $pid, $qty, {$row['price']}, $subtotal)");
                }
            }

            unset($_SESSION['cart']);
            unset($_SESSION['selected_items']);
            unset($_SESSION['buy_now']);

            if ($payment_method === 'momo' || $payment_method === 'vnpay') {
                $show_qr_page = true; 
            } else {
                header("Location: quanlydonhang.php?status=Chờ xác nhận");
                exit();
            }
        } else {
            $error = 'Lỗi lưu đơn hàng: ' . mysqli_error($link);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thanh toán | Daisy Flower</title>
  <link rel="stylesheet" href="style.css">
  <style>
      .payment-methods { display: flex; gap: 15px; margin-bottom: 20px; }
      .payment-option { flex: 1; padding: 15px; border: 2px solid #ddd; border-radius: 8px; text-align: center; cursor: pointer; font-weight: bold; }
      .payment-option.selected { border-color: #d16b86; background: #fff0f5; color: #d16b86; }
      .qr-overlay { position: fixed; top:0; left:0; width: 100%; height: 100%; background: #fff; z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;}
      .qr-box { background: #fdf2f5; padding: 40px; border-radius: 15px; border: 2px solid #d16b86; box-shadow: 0 10px 30px rgba(209,107,134,0.2); }
  </style>
</head>
<body>

<?php if($show_qr_page): ?>
    <div class="qr-overlay">
        <div class="qr-box">
            <h2 style="color: #b10053; margin-top:0;">Mã QR Thanh Toán</h2>
            <p>Mã đơn hàng: <strong>#<?php echo $order_id; ?></strong> | Số tiền: <strong style="color:#d10024; font-size: 18px;"><?php echo number_format($total,0); ?>₫</strong></p>
            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" width="220" style="margin: 20px 0; border-radius: 10px;">
            <p style="color: #555; font-size: 15px; max-width: 350px; margin: 0 auto;">Vui lòng quét mã QR để thanh toán.</p>
            <div style="margin-top: 25px; padding: 12px; background: #eef7ff; color: #005baa; border-radius: 5px; font-weight: bold;">
                ⏳ Chờ thanh toán...
            </div>
            <button onclick="window.location.href='quanlydonhang.php?status=Chờ xác nhận'" style="margin-top:20px; padding: 12px 25px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; font-weight: bold;">Tôi đã chuyển khoản xong</button>
        </div>
    </div>
    <script>
        let time = 8;
        setInterval(() => {
            time--;
            document.getElementById('countdown').innerText = time;
            if(time <= 0) { window.location.href = 'quanlydonhang.php?status=Chờ xác nhận'; }
        }, 1000);
    </script>
<?php endif; ?>

<?php include("header.php"); ?>

<div class="checkout-container">
  <h2>Thông Tin Thanh Toán</h2>
  <?php if ($error): ?>
      <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;">⚠️ <?php echo $error; ?></div>
  <?php endif; ?>

  <form method="post">
      <label>Họ tên người nhận:</label>
      <input type="text" name="fullname" required placeholder="Nhập họ và tên">
      <label>Điện thoại:</label>
      <input type="text" name="phone" required placeholder="Nhập số điện thoại">
      <label>Địa chỉ giao hoa:</label>
      <textarea name="address" rows="3" required placeholder="Nhập địa chỉ nhận hàng"></textarea>

      <label style="margin-top:15px; display:block;">Hình thức thanh toán:</label>
      <div class="payment-methods">
        <label class="payment-option selected" id="lbl-cod">
            <input type="radio" name="payment_method" value="cod" checked style="display:none;"> Tiền mặt (COD)
        </label>
        <label class="payment-option" id="lbl-momo">
            <input type="radio" name="payment_method" value="momo" style="display:none;"> Ví MoMo
        </label>
        <label class="payment-option" id="lbl-vnpay">
            <input type="radio" name="payment_method" value="vnpay" style="display:none;"> VNPay
        </label>
      </div>
      <button type="submit" class="btn-checkout" style="width:100%; font-size: 16px;">Xác nhận đặt hàng</button>
  </form>
</div>

<script>
  const radios = document.querySelectorAll('input[name="payment_method"]');
  radios.forEach(r => r.addEventListener('change', function () {
      document.getElementById('lbl-cod').classList.toggle('selected', r.value === 'cod');
      document.getElementById('lbl-momo').classList.toggle('selected', r.value === 'momo');
      document.getElementById('lbl-vnpay').classList.toggle('selected', r.value === 'vnpay');
  }));
</script>

<?php include("footer.php"); ?>
</body>
</html>