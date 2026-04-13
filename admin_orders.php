<?php
session_start();
include("connect.php");

// Khai báo danh sách trạng thái chuẩn (Đã bỏ Yêu cầu hủy)
$statuses = ['Chờ xác nhận', 'Chờ lấy hàng', 'Đang giao hàng', 'Hoàn thành', 'Đã hủy'];

// 1. XỬ LÝ CẬP NHẬT TRẠNG THÁI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($link, $_POST['new_status']);
    
    mysqli_query($link, "UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    
    // Ép trình duyệt nhảy về đúng Tab trạng thái vừa cập nhật
    echo "<script>window.location.href='admin_orders.php?status=" . urlencode($new_status) . "';</script>";
    exit();
}

// 2. LẤY TRẠNG THÁI HIỆN TẠI TỪ URL
$current_filter = isset($_GET['status']) ? $_GET['status'] : 'Chờ xác nhận';

// 3. TRUY VẤN ĐƠN HÀNG (Lấy sau khi đã Update xong)
$sql = "SELECT * FROM orders WHERE status = '$current_filter' ORDER BY id DESC";
$orders = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng | Admin</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f7f6; padding: 20px;}
        .admin-container { max-width: 1200px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .order-tabs { display: flex; background: #fff; margin-bottom: 25px; border-bottom: 2px solid #eee; overflow-x: auto; }
        .tab-item { flex: 1; text-align: center; padding: 15px 10px; text-decoration: none; color: #666; font-weight: bold; border-bottom: 3px solid transparent; transition: 0.3s; white-space: nowrap; }
        .tab-item.active { color: #d16b86; border-bottom-color: #d16b86; background: #fffcfd; }
        .tab-item:hover { background: #fdf2f5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background: #333; color: #fff; }
        .status-select { padding: 6px; border-radius: 4px; border: 1px solid #ccc; font-size: 14px; }
        .btn-update { background: #27ae60; color: #fff; border: none; padding: 7px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .refund-info { background: #fff0f2; border: 1px solid #f2cbd3; padding: 8px; border-radius: 5px; margin-top: 5px; font-size: 13px; color: #b10053; }
    </style>
</head>
<body>
<div class="admin-container">
    <h2>📦 QUẢN LÝ ĐƠN HÀNG HỆ THỐNG</h2>
    
    <div style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
        <a href="admin_products.php" style="text-decoration:none; color:#555;">🛍️ Sản phẩm</a> | 
        <a href="admin_customers.php" style="text-decoration:none; color:#555;">👥 Khách hàng</a> |
        <b style="color:#d16b86;">📦 Đơn hàng</b>
    </div>

    <div class="order-tabs">
        <?php foreach($statuses as $st): ?>
            <a href="?status=<?php echo urlencode($st); ?>" class="tab-item <?php echo ($current_filter == $st) ? 'active' : ''; ?>">
                <?php echo $st; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <table>
        <tr>
            <th width="50">ID</th>
            <th>Khách hàng</th>
            <th>Thanh toán</th>
            <th>Trạng thái & Hoàn tiền</th>
            <th>Hành động</th>
        </tr>
        <?php if(mysqli_num_rows($orders) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($row['fullname']); ?></strong><br>
                    <small><?php echo $row['phone']; ?></small>
                </td>
                <td>
                    <span style="font-weight:bold; color:#d10024;"><?php echo number_format($row['total'], 0); ?>₫</span><br>
                    <small style="text-transform:uppercase;"><?php echo $row['payment_method']; ?></small>
                </td>
                <td>
                    <b style="color:#d16b86;"><?php echo $row['status']; ?></b>
                    <?php if(!empty($row['refund_info'])): ?>
                        <div class="refund-info"><strong>STK:</strong> <?php echo htmlspecialchars($row['refund_info']); ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="POST" style="display: flex; gap: 5px;">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="new_status" class="status-select">
                            <?php foreach($statuses as $opt): ?>
                                <option value="<?php echo $opt; ?>" <?php echo ($row['status'] == $opt) ? 'selected' : ''; ?>>
                                    <?php echo $opt; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_status" class="btn-update">Lưu</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center; padding: 50px; color:#999;">Không có đơn hàng nào trong mục <b><?php echo $current_filter; ?></b>.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>