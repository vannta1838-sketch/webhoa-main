<?php
session_start();
include("connect.php");

$uid = (int)$_GET['uid'];
$user_res = mysqli_query($link, "SELECT username FROM users WHERE id = $uid");
$user_data = mysqli_fetch_assoc($user_res);

$status_list = ['Chờ xác nhận', 'Chờ lấy hàng', 'Đang giao hàng', 'Hoàn thành', 'Đã hủy'];

// XỬ LÝ CẬP NHẬT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $oid = (int)$_POST['order_id'];
    $st = mysqli_real_escape_string($link, $_POST['new_status']);
    mysqli_query($link, "UPDATE orders SET status = '$st' WHERE id = $oid");
    
    // Tải lại trang bằng JS để cập nhật hiển thị mới nhất
    echo "<script>window.location.href='admin_customer_orders.php?uid=$uid';</script>";
    exit();
}

$orders = mysqli_query($link, "SELECT * FROM orders WHERE user_id = $uid ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng: <?php echo htmlspecialchars($user_data['username']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background: #333; color: #fff; }
        .btn-save { background: #27ae60; color: #fff; border: none; padding: 7px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .status-now { font-weight: bold; color: #d16b86; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>
<div class="container">
    <a href="admin_customers.php" style="color: #666; text-decoration: none;">&larr; Quay lại danh sách khách hàng</a>
    <h2 style="margin-top: 20px;">Lịch sử đơn hàng: <span style="color: #d16b86;"><?php echo htmlspecialchars($user_data['username']); ?></span></h2>
    <table>
        <tr>
            <th>Mã đơn</th>
            <th>Tổng tiền</th>
            <th>Thanh toán</th>
            <th>Trạng thái hiện tại</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td style="font-weight:bold; color:red;"><?php echo number_format($row['total']); ?>₫</td>
            <td><?php echo strtoupper($row['payment_method']); ?></td>
            <td><span class="status-now"><?php echo $row['status']; ?></span></td>
            <td>
                <form method="POST" style="display:flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                    <select name="new_status" style="padding:5px; border-radius: 4px; border: 1px solid #ccc;">
                        <?php foreach($status_list as $st): ?>
                            <option value="<?php echo $st; ?>" <?php if($row['status'] == $st) echo 'selected'; ?>>
                                <?php echo $st; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="update_status" class="btn-save">Lưu</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>